<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CaterogyController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\OtpController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ShopController;
use App\Http\Controllers\Api\UserController;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// product
Route::get('/products', [ProductController::class, 'GetAllProducts']);
Route::get('/categories', [CaterogyController::class, 'GetCategories']);
Route::get('/product/details/{productID}', [ProductController::class, 'GetProductDetails']);
Route::middleware('auth:sanctum')->group(function() {
    Route::get('/shop/products/page/{pageID}', [ProductController::class, 'GetShopProductsWithPage']); 
    Route::get('/products/{productID}', [ProductController::class, 'GetProductWithID']);
    Route::put('/store_or_update_product/{productID?}', [ProductController::class, 'StoreOrUpdateProduct']);
    Route::delete('/product/delete/{productID}', [ProductController::class, 'DeleteProduct']);
});

// user
Route::post('/send-code', [OtpController::class, 'SendCode']);
Route::post('/register', [AuthController::class, 'Register']);
Route::post('/login', [AuthController::class, 'Login']);
// 必須掛上 auth:sanctum，不然它不知道是誰在請求，會噴 401
Route::middleware('auth:sanctum')->group(function() {
    Route::get('/user', [UserController::class, 'GetUser']);
    Route::post('/logout', [AuthController::class, 'Logout']);
    Route::post('/update_email_or_phone', [UserController::class, 'UpdateEmailOrPhone']);
    Route::post('/update_profile', [UserController::class, 'UpdateProfile']);
});

// shop
Route::middleware('auth:sanctum')->group(function() {
    Route::get('/shop/profile', [ShopController::class, 'GetShopProfile']);
    Route::post('/shop/profile/update', [ShopController::class, 'UpdateShopProfile']);
});

// Cart
Route::middleware('auth:sanctum')->group(function() {
    Route::get('/user/carts', [CartController::class, 'GetUserCarts']);
    Route::post('/user/cart/create', [CartController::class, 'AddProductToCart']);
    Route::post('/user/cart/check_product_in_cart', [CartController::class, 'CheckProductInCart']);
    Route::delete('/user/cart/remove/{productID}', [CartController::class, 'RemoveProductInCart']);
});

// Order
Route::middleware('auth:sanctum')->group(function() {
    Route::get('/orders', [OrderController::class, 'GetOrders']);
    Route::get('/order/{orderID}', [OrderController::class, 'GetOrderWithID']);
    Route::post('/order/create', [OrderController::class, 'CreateOrder']);
});