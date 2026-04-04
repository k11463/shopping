<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CaterogyController;
use App\Http\Controllers\Api\OtpController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\UserController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/products', [ProductController::class, 'GetAllProducts']);
Route::get('/categories', [CaterogyController::class, 'GetCategories']);
Route::middleware('auth:sanctum')->group(function() {
    Route::get('/user/products', [ProductController::class, 'GetUserProducts']);
    Route::get('/user/products/page/{pageID}', [ProductController::class, 'GetUserProductsWithPage']);
    Route::get('/products/{productID}', [ProductController::class, 'GetProductWithID']);
    Route::put('/store_or_update_product/{productID?}', [ProductController::class, 'StoreOrUpdateProduct']);
    Route::delete('/product/delete/{productID}', [ProductController::class, 'DeleteProduct']);
});

Route::post('/send-code', [OtpController::class, 'SendCode']);
Route::post('/register', [AuthController::class, 'Register']);
Route::post('/login', [AuthController::class, 'Login']);
// 必須掛上 auth:sanctum，不然它不知道是誰在請求，會噴 401
Route::middleware('auth:sanctum')->group(function() {
    Route::get('/user', [UserController::class, 'GetUser']);
    Route::post('/logout', [AuthController::class, 'Logout']);
    Route::post('/update_email_or_phone', [UserController::class, 'UpdateEmailOrPhone']);
    Route::post('/update_profile', [UserController::class, 'UpdateProfile']);
    Route::post('/update_avatar', [UserController::class, 'UpdateAvatar']);
});