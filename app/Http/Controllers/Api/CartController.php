<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function GetUserCarts(Request $req)
    {
        return $req->user()->carts()->with('product.images')->get();
    }

    public function CheckProductInCart(Request $req)
    {
        $exist = Cart::where('user_id', $req->user()->id)->where('product_id', $req->productID)->exists();

        if ($exist) return response()->json("購物車已有此商品", 422);

        return response()->json("購物車沒有此商品，可增加");
    }

    public function AddProductToCart(Request $req)
    {
        $user = $req->user();
        $productID = $req->productID;
        $amount = $req->amount;

        // 找出商品部確認庫存是否足夠
        $product = Product::find($productID);
        if (!$product) return response()->json("找不到該商品", 422);

        if ($amount > $product->stock) return response()->json("庫存不足，目前庫存僅剩 {$product->stock} 件", 422);

        Cart::updateOrCreate(
            [
                'user_id' => $user->id,
                'product_id' => $productID,
                'amount_at_added' => $amount
            ],
        );

        return response()->json("商品已加入購物車");
    }
}
