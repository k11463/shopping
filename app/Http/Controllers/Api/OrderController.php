<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderCommentImage;
use App\Models\Product;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\OrderCommentRequest;
use Carbon\Carbon;
use Validator;

use function PHPUnit\Framework\isEmpty;
use function PHPUnit\Framework\isTrue;

class OrderController extends Controller
{
    public function CreateOrder(Request $req)
    {
        // 照賣場分類
        $itemsByShop = collect($req->items)->groupBy('shop_id');

        $user = $req->user();
        if ($user->name === '' || $user->name === null || $user->phone === '' || $user->phone === null){
            return response()->json("需設定真實姓名以及電話才可下單", 422);
        }

        try {
            return DB::transaction(function () use ($req, $itemsByShop, $user) {

                foreach ($itemsByShop as $shopID => $items) {

                    $shop = $user->shop;
                    if ($shop){
                        if ($shop->id === $shopID){
                            throw new \Exception("不可購買自己的商品", );
                        }
                    }

                    // 雖然前端有了但保險起見後端也計算一次
                    $totalPrice = $items->sum(fn($item) => $item['productPrice'] * $item['amount']);

                    $order = Order::create([
                        'user_id' => $req->user()->id,
                        'shop_id' => $shopID,
                        'total_price' => $totalPrice,
                    ]);

                    foreach ($items as $item){
                        // 卡庫存用 lockForUpdate: 假設A和B同時購買商品 庫存剩下1 如果A先進了會鎖住等A動作完(購買成功或失敗)才會輪到B
                        $product = Product::where('id', $item['productID'])->lockForUpdate()->first();

                        // 檢查庫存是否足夠
                        if (!$product || $product->stock < $item['amount']) {
                            throw new \Exception("找不到商品或商品庫存不足");
                        }

                        // 扣除商品
                        $product->decrement('stock', $item['amount']);

                        $order->items()->create([
                            'order_id' => $order->id,
                            'product_id' => $item['productID'],
                            'amount' => $item['amount'],
                            'total_price' => $item['productPrice'] * $item['amount'],
                        ]);

                        // 扣除購物車內對應商品
                        if (isset($item['cartsID']))
                            Cart::where('id', $item['cartsID'])->delete();
                    }
                }

                $order->status()->create([
                    'order_id' => $order->id,
                    'status' => 0
                ]);

                $order->logistics_statuses()->create([
                    'status_msg' => "訂單已建立"
                ]);

                return response()->json("訂單建立成功");
            });
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function GetOrderWithID(Order $orderID)
    {
        return $orderID->load(['status', 'shop', 'items.product.images', 'buyer', 'logistics_statuses', 'logistics_address']);
    }

    public function GetOrders($role, $statusIndex = null)
    {
        $query = null;

        if ($role === 'seller'){
            // shop為hasOne所以不能加括號
            $query = Auth::user()->shop->orders()->with(['status', 'shop', 'items.product.images']);
        }
        else if ($role === 'buyer'){
            $query = Auth::user()->orders()->with(['status', 'shop', 'items.product.images']);
        }

        if ($statusIndex !== null){
            $query = $query->withCount('status')->having('status_count', (int)$statusIndex);
        }

        $orders = $query->orderBy('created_at', 'desc')->get();
        // \Log::info("orders: " . $orders);

        if ($orders->isEmpty()) return response()->json('找不到任何訂單', 404);

        return $orders;
    }

    public function RemoveOrderWithID($orderID)
    {
        try{
            $order = Order::findOrFail($orderID);

            if ($order->status()->count() > 2){
                return response()->json('已發貨，不可取消訂單', 422);
            }

            $user = Auth::user();
            // optional：當值為null時不會報錯而是直接填入null
            $is_seller = optional($user->shop)->id === $order->shop_id;
            $is_buyer = $user->id === $order->user_id;

            if (!$is_buyer && !$is_seller){
                    return response()->json("當前使用者沒有刪除此訂單的權限", 403);
            }

            return DB::transaction(function () use ($order) {

                // 待加上退款邏輯

                $items = $order->items;

                foreach ($items as $item){
                    // increment會自動儲存且會直接在資料庫層級執行 不需要額外save()
                    // 相當於 $product->stock += $item->amount; + $product->save();
                    $item->product->increment('stock', $item->amount);
                }

                $order->delete();

                return response()->json("刪除訂單成功", 200);
        });
        }
        catch (\Exception $e) {
            return response()->json($e->getMessage(), 400);
        }
    }

    public function FinishOrder(Request $req)
    {
        $order = Order::where('id', $req->order_id)->where('user_id', Auth::user()->id)->firstOrFail();
        if (!$order) return response()->json("找不到這張訂單", 404);
        // \Log::info('FinishOrder: ' . $order);
        try{
            return DB::transaction(function () use ($order) {
                $order->status()->create([
                    'status' => 5
                ]);
                
                $order->logistics_statuses()->create([
                    'status_msg' => '訂單已完成'
                ]);

                return response()->json("訂單完成", 200);
            });
        }
        catch(\Exception $e){
            return response()->json($e->getMessage(), 400);
        }
    }

    public function GetOrderWithStatusIndex($index)
    {
        $orders = Order::where('user_id', Auth::user()->id)->withCount('status')->having('status_count', $index)->get();
        if (isEmpty($orders)) return response()->json('此用戶沒有任何訂單');
        return response()->json($orders);
    }

    public function CreateOrderComment(OrderCommentRequest $req)
    {
        try{
            $order = Order::where('id', $req->order_id)->where('user_id', Auth::user()->id)->firstOrFail();
            if ($order->is_review)
                return response()->json("此訂單已評論過", 400);
            DB::transaction(function () use ($order, $req) {
                foreach($req->product_id as $index => $id) {
                    $comment = $order->comments()->create([
                        'product_id' => $id,
                        'user_id' => Auth::user()->id,
                        'rating' =>  $req->rating[$index],
                        'content' => $req->content[$index],
                        'created_at' => Carbon::now()
                    ]);

                    if ($req->hasFile("images.$id")){
                        $files = $req->file("images.$id");
                        foreach($files as $fileIndex => $file){
                            $hashedFile = md5_file($file->getRealPath());
                            $existingImage = OrderCommentImage::where('hash', $hashedFile)->first();
                            $path = $existingImage && \Storage::disk('public')->exists($existingImage->path) ? $existingImage->path : $file->store('order_comments', 'public');
                            $comment->images()->create([
                                'path' => $path,
                                'hash' => $hashedFile,
                                'sort_order' => $fileIndex
                            ]);
                        }
                    }

                    $order->is_review = true;
                    $order->save();
                }
            });
            return response()->json('評論成功', 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json("找不到對應的訂單", 404);
        }
        catch(\Exception $e){
            \Log::error('comment error: ' . $e->getMessage());
            \Log::error('trace: ' . $e->getTraceAsString());
            return response()->json($e->getMessage(), 400);
        }
    }
}
