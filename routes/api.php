<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CaterogyController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\OtpController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ShopController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\ShippingAddressController;
use App\Http\Controllers\Api\LogisticsController;
use App\Http\Controllers\Api\SupervisorController;
use App\Http\Middleware\CheckSupervisor;
use Illuminate\Support\Facades\Route;

// 分類
Route::get('/categories', [CaterogyController::class, 'GetAllCategories']);
Route::middleware(['auth:sanctum', CheckSupervisor::class])->group(function () {
   Route::post('/category/add_child', [CaterogyController::class, 'AddChildCategory']); 
   Route::post('/category/update', [CaterogyController::class, 'UpdateCategory']);
   Route::delete('/category/delete/{categoryID}', [CaterogyController::class, 'RemoveCategory']);
});

// product
Route::get('/products', [ProductController::class, 'GetAllProducts']);
Route::get('/product/details/{productID}', [ProductController::class, 'GetProductDetails']);
Route::middleware('auth:sanctum')->group(function() {
    Route::get('/shop/products/page/{pageID}', [ProductController::class, 'GetShopProductsWithPage']); 
    Route::get('/products/{productID}', [ProductController::class, 'GetProductWithID']);
    Route::put('/store_or_update_product/{productID?}', [ProductController::class, 'StoreOrUpdateProduct']);
    Route::delete('/product/delete/{productID}', [ProductController::class, 'DeleteProduct']);
});

// product review
Route::get('/product/reviews/{productID}/has_images', [ProductController::class, 'GetProductReviewsHasImages']);
Route::get('/product/reviews/{productID}/{rate}', [ProductController::class, 'GetProductReviewsWithRate']);
Route::get('/product/reviews/{productID}', [ProductController::class, 'GetProductReviewsAll']);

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
    Route::post('/user/cart/check_product_exist', [CartController::class, 'CheckProductInCart']);
    Route::post('/user/cart/update_product_amount', [CartController::class, 'UpdateProductAmountInCart']);
    Route::delete('/user/cart/remove/{productID}', [CartController::class, 'RemoveProductInCart']);
});

// Order
Route::middleware('auth:sanctum')->group(function() {
    Route::get('/orders/{role}/{statusIndex?}', [OrderController::class, 'GetOrders']);
    Route::get('/order/{orderID}', [OrderController::class, 'GetOrderWithID']);
    Route::get('/order/status/{index}', [OrderController::class, 'GetOrderWithStatusIndex']);
    Route::post('/order/finish', [OrderController::class, 'FinishOrder']);
    Route::post('/order/create', [OrderController::class, 'CreateOrder']);
    Route::post('/order/comment/create', [OrderController::class, 'CreateOrderComment']);
    Route::delete('/order/delete/{orderID}', [OrderController::class, 'RemoveOrderWithID']);
});

// 綠界金流
Route::post('/order/payment', [PaymentController::class, 'Checkout'])->middleware('auth:sanctum');
Route::post('/payment/callback', [PaymentController::class, 'callback']);

// 買家地址管理
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/shipping-address', [ShippingAddressController::class, 'GetShippingAddress']);
    Route::post('/shipping-address', [ShippingAddressController::class, 'CreateShippingAddress']);
    Route::delete('/shipping-address/{id}', [ShippingAddressController::class, 'RemoveShippingAddress']);
    Route::patch('/shipping-address/{id}/default', [ShippingAddressController::class, 'setDefault']);
});

// 物流
Route::get('/logistics/selected-store', [LogisticsController::class, 'GetSelectedStore']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logistics/store-map', [LogisticsController::class, 'GetStoreMapForm']);
    Route::post('/logistics/create', [LogisticsController::class, 'CreateShipping']);
});
// 綠界物流
Route::post('/logistics/store-reply', [LogisticsController::class, 'SelectedStoreReply']);
Route::post('/logistics/callback', [LogisticsController::class, 'callback']);

// 模擬用
Route::get('/order/arrive_store/{orderID}', [PaymentController::class, 'SimulationArriveStore']);
Route::get('/order/received/{orderID}', [PaymentController::class, 'SimulationReceived']);

// 管理員
Route::post('/supervisor/login', [SupervisorController::class, 'Login']);
Route::middleware('auth:sanctum')->group(function() {
    Route::get('/supervisor', [SupervisorController::class, 'GetSupervisor']);
});