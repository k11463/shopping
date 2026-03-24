<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductController::class, 'Index']);

Route::post('/register', [AuthController::class, 'Register']);
Route::post('/send-code', [AuthController::class, 'SendCode']);
