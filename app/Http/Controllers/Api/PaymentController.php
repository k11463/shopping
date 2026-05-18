<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ShippingAddressRequest;
use Illuminate\Http\Request;
use App\Services\EcpayPaymentService;
use App\Models\Order;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    protected EcpayPaymentService $ecpayService;
    public function __construct(EcpayPaymentService $ecpayService) {
        $this->ecpayService = $ecpayService;
    }

    /**
     * 前端呼叫此 API，取得綠界自動提交的表單 HTML
     */
    public function Checkout(Request $request)
    {
        $order = Order::where('id', $request->order_id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();
        \Log::info('orderID '.$order->id);
        if (!$request->has('shipping_address')){
            return response()->json("收件地址資訊不存在", 422);
        }

        $shipping_address_data = json_decode($request->shipping_address, true);
        // 複製 $request 並將 $shipping_address_data 的資訊取代 $request 相同的值，??[]為如果null不給空陣列會報錯
        $addressReq = ShippingAddressRequest::createFrom($request)->replace($shipping_address_data ?? [])
        ->setContainer(app()) // 不加這行會報錯 Call to a member function call() on null，原因為少了laravel的容器
        ->setRedirector(app(\Illuminate\Routing\Redirector::class)); // 補上轉址器零件
        // 啟用 Request 驗證，有問題會直接報錯，沒問題就會繼續執行下一步
        $addressReq->validateResolved();
        $order->logistics_address()->updateOrCreate(
            ['order_id' => $order->id],
            [
                'receiver_name' => $shipping_address_data['receiver_name'],
                'receiver_phone' => $shipping_address_data['receiver_phone'],
                'logistics_sub_type' => $shipping_address_data['logistics_sub_type'],
                'receive_address' => $shipping_address_data['receive_address'],
            ]
        );

        // 產生綠界表單 HTML
        $formHtml = $this->ecpayService->generateOrderData($order);

        return response()->json(['form' => $formHtml]);
    }

    /**
     * 綠界付款後，背景 POST 通知此路由 
     */
    public function Callback(Request $request)
    {
        $data = $request->all();

        try {
            // 驗證簽章
            $this->ecpayService->verifyCallback($data);
        } catch (\Exception $e) {
            // 驗證失敗，可能是偽造請求
            return response('0|Error', 200);
        }

        try{
            return DB::transaction(function () use ($data) {
                $order = Order::where('order_no', $data['MerchantTradeNo'])->first();
                if (!$order) {
                    return response('0|Order Not Found', 200);
                }
                // 付款成功更新訂單狀態
                if ($data['RtnCode'] === '1') {
                    $order->status()->create(['order_id' => $order->id, 'status' => 1]);
                    $order->logistics_statuses()->create([
                        'status_msg' => '付款成功，賣家將於確認訂單後出貨'
                    ]);
                }
                else {
                    $order->update(['order_no' => now()->format('YmdHis') . Str::random(4)]);
                }

                // 綠界規定必須回傳這個字串，否則它會一直重試
                return response('1|OK', 200);
            });
        }
        catch(\Exception $e){
            \Log::info("payment calback error: " + $e->getMessage());
            return response('1|OK', 200);
        }
    }

    // 模擬包裹已送達門市
    public function SimulationArriveStore(Order $orderID)
    {
        \Log::info("hello");
        $order = $orderID;
        try{
            return DB::transaction(function () use($order) {
                $order->status()->create(['order_id' => $order->id, 'status' => 3]);
                $order->logistics_statuses()->create([
                    'status_msg' => '包裹已抵達門市'
                ]);
            });
        }catch(\Exception $e){
            return response()->json($e->getMessage(), 400);
        }
    }

    // 模擬包裹已被取貨
    public function SimulationReceived(Order $orderID)
    {
        \Log::info("hello");
        $order = $orderID;
        try{
            return DB::transaction(function () use($order) {
                $order->status()->create(['order_id' => $order->id, 'status' => 4]);
                $order->logistics_statuses()->create([
                    'status_msg' => '買家已取貨'
                ]);
            });
        }catch(\Exception $e){
            return response()->json($e->getMessage(), 400);
        }
    }
}
