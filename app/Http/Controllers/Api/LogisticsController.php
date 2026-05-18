<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\EcpayLogisticsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LogisticsController extends Controller
{
    protected EcpayLogisticsService $logisticsService;

    public function __construct(EcpayLogisticsService $logisticsService)
    {
        $this->logisticsService = $logisticsService;
    }

    /**
     * 取得選店地圖表單
     */
    public function GetStoreMapForm(Request $request)
    {
        $formHtml = $this->logisticsService->generateStoreMapForm(
            $request->logistics_sub_type, $request->token
        );

        cache()->put('redirect_path', $request->path, now()->addMinutes(10));

        return response()->json(['form' => $formHtml]);
    }

    /**
     * 綠界選完門市後 POST 回這裡
     */
    public function SelectedStoreReply(Request $request)
    {
        cache()->put('store_' . $request->ExtraData ,[
            'store_id'           => $request->CVSStoreID,
            'store_name'         => $request->CVSStoreName,
            'logistics_sub_type' => $request->LogisticsSubType,
        ], now()->addMinutes(10));

        $redirectURL = url(cache()->get('redirect_path').'?token='.$request->ExtraData);
        // $redirectURL = url('/admin/buyer/shipping_address'.'?token='.$request->ExtraData);

        return redirect($redirectURL);
    }

    /**
     * 取得 session 裡的門市資料
     */
    public function GetSelectedStore(Request $req)
    {

        $data = cache()->get('store_' . $req->token);

        return response()->json($data ?? ['store_id' => null]);
    }

    /**
     * 賣家出貨，建立物流訂單
     */
    public function CreateShipping(Request $request)
    {
        $order = Order::with(['buyer.shipping_address', 'items.product', 'shop.owner'])
            ->where('id', $request->order_id)
            ->firstOrFail();

        if ($order->shipping_no) {
            return response()->json(['error' => '此訂單已建立物流'], 400);
        }
        
        $result = $this->logisticsService->createShippingOrder($order);
        
        if ($result['RtnCode'] === '300') {
            try{
                return DB::transaction(function () use ($order, $result) {
                    $order->update(['shipping_no' => $result['AllPayLogisticsID']]);
                    $order->status()->create([
                        'order_id' => $order->id,
                        'status'   => 2 
                    ]);
                    $order->logistics_statuses()->create([
                        'status_msg' => '訂單已出貨'
                    ]);

                    return response()->json('建立物流訂單成功');
                });
            }
            catch(\Exception $e){
                return response()->json(['error' => $e->getMessage()], 400);
            }
        }

        return response()->json($result['RtnMsg'], 400);
    }

    /**
     * 綠界物流狀態更新通知
     */
    public function callback(Request $request)
    {
        $order = Order::where('order_no', $request->MerchantTradeNo)->first();

        try{
            return DB::transaction(function () use($order, $request) {
                if ($order) {
                    $order->update(['shipping_no' => $request->AllPayLogisticsID]);

                    $order->logistics_statuses()->create([
                        'status_msg' => $request->RtnMsg
                    ]);

                    match ($request->RtnCode) {
                        '2030' => $order->status()->create([
                            'order_id' => $order->id,
                            'status' => 3 //包裹抵達門市
                        ]),
                        '2067' => $order->status()->create([
                            'order_id' => $order->id,
                            'status' => 4 //買家取件成功
                        ]),
                        // '2068' => $order->status()->create([
                        //     'order_id' => $order->id,
                        //     'status' => 3 //包裹逾期未取
                        // ]),
                        default => null
                    };
                }

                return response('1|OK', 200);
            });
        }
        catch(\Exception $e){
            \Log::error('logistics callback error: ' . $e->getMessage());
            return response('1|OK', 200); // 綠界只能回傳1|OK，錯誤就寫在LOG裡面
        }
    }
}