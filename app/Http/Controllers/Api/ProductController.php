<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductStoreRequest;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // 首頁暫時用
    public function GetAllProducts()
    {
        $product = Product::with(['images' => function($query){
            $query->orderBy('sort_order', 'asc');
        }, 'category'])->get();

        return $product;
    }

    // 建立和更新商品
    public function StoreOrUpdateProduct(ProductStoreRequest $req, $productID = null)
    {
        // 使用transaction可以避免當主機空間滿無法儲存多的商品圖片時造成商品沒有圖片的狀況
        // 當主機空間滿時會直接rollback結束建立資料
        return DB::transaction(function() use ($req, $productID){
            
            // 處理除了圖片以外的資料
            // 有 $id 就更新，沒 $id 就新增
            $product = Product::updateOrCreate(
                ['id' => $productID],
                [
                    'title' => $req->title,
                    'category_id' => $req->category_id,
                    'price' => $req->price,
                    'stock' => $req->stock,
                    'description' => $req->description,
                    'shop_id' => Auth::user()->shop->id
                ]
            );

            // 處理圖片刪除
            if ($req->has('deleted_images') && is_array($req->deleted_images)){
                $product->images()->whereIn('id', $req->deleted_images)->delete();
            }

            // 更改圖片順序
            if ($req->has('existing_images')){
                foreach($req->existing_images as $index => $imageId){
                    $product->images()->where('id', $imageId)->update([
                        'sort_order' => $req->existing_sort[$index]
                    ]);
                }
            }

            // 處理圖片上傳
            if ($req->hasFile('images')){
                foreach($req->file('images') as $index => $image){
                    // 計算檔案雜湊值(後面用來比對資料庫是否有同樣的圖片避免浪費空間)
                    $hashedFile = md5_file($image->getRealPath()); // 使用getRealPath是為了拿到圖片的暫存路徑，如果直接對圖片加密得到的是加密過的【圖片物件】而不是【圖片內容】

                    $existingImage = ProductImage::where('hash', $hashedFile)->first();

                    $path = $existingImage ? $existingImage->path : $image->store('products', 'public');

                    $product->images()->create([
                        'path' => $path,
                        'hash' => $hashedFile,
                        'sort_order' => $req->images_sort[$index]
                    ]);                  
                }
            }

            $message = $productID ? '商品更新成功' : '商品刊登成功';
            return response()->json(['message' => $message], $productID ? 200 : 201);
        });
    }

    // 商品管理頁面用
    public function GetShopProductsWithPage(Request $req, $pageID)
    {
        Paginator::currentPageResolver(function () use ($pageID){
            return $pageID;
        });

        $products = $req->user()->shop->products()->with(['images' => function($query){
            $query->orderBy('sort_order', 'asc');
        }])->paginate(10);

        return response()->json($products);
    }

    // 更新頁面抓資料用
    public function GetProductWithID(Product $productID)
    {
        $product = $productID->load(['images' => function($query){
            $query->orderBy('sort_order', 'asc');
        }]);

        return $product;
    }

    // 單一商品頁面用
    public function GetProductDetails(Product $productID)
    {
        $product = $productID->load(['images' => function($query){
            $query->orderBy('sort_order', 'asc');
        }, 'shop.user', 'category.parents']);
        
        return response()->json($product);
    }

    public function DeleteProduct(Product $productID)
    {
        $imagePaths = $productID->images()->pluck('path')->toArray();

        return DB::transaction(function () use ($productID, $imagePaths) {
            //$productID->images()->delete(); 如果product_images表上沒加cascade則需要加上這行
            $productID->delete();
            // 刪除實體資料避免空間浪費
            foreach($imagePaths as $path){
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }

            return response()->json(['message' => '成功刪除商品'], 200);
        });
    }
}
