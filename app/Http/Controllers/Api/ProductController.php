<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductStoreRequest;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\UploadedFile;

class ProductController extends Controller
{
    public function GetProducts()
    {
        return response()->json(Product::with(['category', 'user', 'images'])->get());
    }

    public function CreateProduct(ProductStoreRequest $req)
    {
        // 使用transaction可以避免當主機空間滿無法儲存多的商品圖片時造成商品沒有圖片的狀況
        // 當主機空間滿時會直接rollback結束建立資料
        return DB::transaction(function() use ($req){
            
            // 處理除了圖片以外的資料
            $product = Product::create([
                'title' => $req->title,
                'category_id' => $req->category_id,
                'price' => $req->price,
                'stock' => $req->stock,
                'description' => $req->description,
                'user_id' => Auth::id()
            ]);

            // 處理圖片
            if ($req->hasFile('images')){
                foreach($req->file('images') as $image){
                    // 計算檔案雜湊值(後面用來比對資料庫是否有同樣的圖片避免浪費空間)
                    $hashedFile = md5_file($image->getRealPath()); // 使用getRealPath是為了拿到圖片的暫存路徑，如果直接對圖片加密得到的是加密過的【圖片物件】而不是【圖片內容】

                    $existingImage = ProductImage::where('hash', $hashedFile)->first();

                    if ($existingImage){
                        $product->images()->create([
                            'path' => $existingImage->path,
                            'hash' => $hashedFile
                        ]);
                    }else {
                        $path = $image->store('products', 'public');
                        $product->images()->create([
                            'path' => $path,
                            'hash' => $hashedFile
                        ]);
                    }                    
                }
            }

            return response()->json(['message' => '商品刊登成功'], 201);
        });
    }
}
