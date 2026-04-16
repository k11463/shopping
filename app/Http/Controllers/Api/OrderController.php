<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function CreateOrder(Request $req)
    {
        // 照賣場分類
        $itemsByShop = collect($req->items)->groupBy('shop_id');

        try {
            return DB::transaction(function () use ($req, $itemsByShop) {

                foreach ($itemsByShop as $shopID => $items) {

                    // 雖然前端有了但保險起見後端也計算一次
                    $totalPrice = $items->sum(fn($item) => $item['productPrice'] * $item['amount']);

                    $order = Order::create([
                        'user_id' => $req->user()->id,
                        'shop_id' => $shopID,
                        'total_price' => $totalPrice,
                        'shipping_address' =>$req->shipping_address,
                    ]);

                    $order->status()->create([
                        'order_id' => $order->id,
                        'status' => 0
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
                        Cart::where('id', $item['cartsID'])->delete();
                    }
                }

                return response()->json("訂單建立成功");
            });
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function GetOrderWithID(Order $orderID)
    {
        return $orderID->with(['status', 'shop', 'items.product.images', 'user'])->get();
    }

    public function GetOrders(Request $req)
    {
        return $req->user()->orders()->with(['status', 'shop', 'items.product.images'])->get();
    }

    public function RemoveOrderWithID()
    {
        
    }
}
