<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function GetUserCarts(Request $req)
    {
        return $req->user()->carts()->with('product.images')->get();
    }

    public function CheckProductInCart(Request $req)
    {
        $cartItem = Cart::where('user_id', $req->user()->id)->where('product_id', $req->productID)->first();

        if ($cartItem) return response()->json(['msg' => "購物車已有此商品", 'data' => $cartItem], 422);

        return response()->json("購物車沒有此商品，可增加");
    }

    public function UpdateProductAmountInCart(Request $req)
    {
        $cartItem = Cart::where('user_id', $req->user()->id)->where('product_id', $req->productID)->first();
        if (!$cartItem) {
            return response()->json("找不到該購物車項目", 404);
        }
        if ($cartItem->amount > $cartItem->product->stock){
            return response()->json("購買數量不可超過商品庫存", 404);
        }
        $cartItem->update([
            'amount' => $req->amount
        ]);
         return response()->json("更新數量成功", 200);
    }

    public function AddProductToCart(Request $req)
    {
        $user = $req->user();
        $productID = $req->productID;
        $amount = $req->amount;

        try{
            return DB::transaction(function () use ($user, $productID, $amount) {
                // 找出商品部確認庫存是否足夠
                $product = Product::find($productID);
                if (!$product) throw new \Exception("找不到該商品");

                if ($amount > $product->stock) throw new \Exception("庫存不足，目前庫存僅剩 {$product->stock} 件");

                Cart::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'product_id' => $productID,
                        'amount' => $amount
                    ],
                );

                return response()->json("商品已加入購物車");
            });
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function RemoveProductInCart($productID)
    {
        try {
            return DB::transaction(function () use ($productID) {
                $deleted = DB::table('carts')->where('product_id', $productID)->delete();

                if ($deleted === 0)
                    throw new \Exception("找不到該商品，無法移除", 422);

                return response()->json("成功將商品從購物車移除");
            });
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
}
