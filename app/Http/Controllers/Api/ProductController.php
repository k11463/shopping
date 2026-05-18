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
        if (!$req->user()->shop) {
            return response()->json(
                '此賣家沒有商店權限，請洽管理員詢問'
            , 403);
        }

        try {
            $seller = Auth::user();
            if (!$seller->name || !$seller->phone){
                return response()->json('需至個人資料設定姓名及認證電話後才可刊登商品', 400);
            }

            // 使用transaction可以讓中間步驟只要有一步驟失敗則全部失敗，防止有些步驟成功有些步驟失敗導致的畸形問題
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
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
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
        }, 'shop.owner', 'category.parents', 'shop.comments', 'shop.products']);

        $ratingAvg = $product->comments()->avg('rating') ?: 0;
        // $ratingAvg = round($ratingAvg, 1); // 取至小數點第一位
        $ratingAvg = number_format($ratingAvg, 1); // round的字串版本，可以將4.0轉成字串，否則只會回傳整數4

        // 統計1~5星評價數量
        // 使用 pluck 會得到類似 [5 => 10, 4 => 2] 的格式
        $reviewRatings = $product->comments()
        ->selectRaw('rating, count(*) as count')
        ->groupBy('rating')
        ->pluck('count', 'rating')
        ->all();

        $reviewHasImagesCount = $product->comments()->whereHas('images')->count();

        return response()->json(['product' => $product, 'ratingAvg' => $ratingAvg,
        'reviewRatings' => $reviewRatings, 'reviewHasImagesCount' => $reviewHasImagesCount]);
    }

    public function DeleteProduct(Product $productID)
    {
        $imagePaths = $productID->images()->pluck('path')->toArray();

        try {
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
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function GetProductReviewsWithRate(Product $productID, $rate)
    {
        $product = $productID;
        $reviews = $product->comments()->with(['buyer', 'images'])->where('rating', $rate)->latest()->simplePaginate(10);
        return response()->json($reviews);
    }

    public function GetProductReviewsAll(Product $productID)
    {
        $product = $productID;
        $reviews = $product->comments()->with(['buyer', 'images'])->latest()->simplePaginate(10);
        return response()->json($reviews);
    }

    public function GetProductReviewsHasImages(Product $productID)
    {
        $product = $productID;
        $reviews = $product->comments()->whereHas('images')->with(['buyer', 'images'])->latest()->simplePaginate(10);
        return response()->json($reviews);
    }
}
