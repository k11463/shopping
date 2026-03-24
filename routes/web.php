<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('app');
});

// 萬用路由：捕捉所有網址，並回傳 Vue 進入點
Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');
