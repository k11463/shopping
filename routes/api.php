<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CaterogyController;
use App\Http\Controllers\Api\OtpController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/products', [ProductController::class, 'GetProducts']);
Route::get('/categories', [CaterogyController::class, 'GetCategories']);

Route::post('/register', [AuthController::class, 'Register']);
Route::post('/send-code', [OtpController::class, 'SendCode']);

// 必須掛上 auth:sanctum，不然它不知道是誰在請求，會噴 401
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    // 使用 with('roles') 一次把身分也吐給前端
    return $request->user()->load('roles');
});

Route::post('/login', [AuthController::class, 'Login']);
Route::middleware('auth:sanctum')->group(function(){
    Route::post('/logout', [AuthController::class, 'Logout']);
    Route::post('/update_email_or_phone', [UserController::class, 'UpdateEmailOrPhone']);
    Route::post('/update_profile', [UserController::class, 'UpdateProfile']);
    Route::post('/update_avatar', [UserController::class, 'UpdateAvatar']);
    Route::post('/create_product', [ProductController::class, 'CreateProduct']);
});