<?php

use Illuminate\Support\Facades\Route;
use App\Models\Order;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('app');
});

Route::post('/order-success', function (Request $request) {
    $order = Order::where('order_no', $request->MerchantTradeNo)->firstOrFail();
    $query = http_build_query([
        'order_no' => $request->MerchantTradeNo,
        'price'   => $request->TradeAmt,
        'rtn_code' => $request->RtnCode,
        'rtn_msg'  => $request->RtnMsg,
        'from_ecpay' => '1'
    ]);
    return redirect('/admin/order/'. $order->id . '/buyer' . '?' . $query);
});

// 前端統一由Vue Router接管
Route::get('/{any}', fn() => view('app'))->where('any', '.*');
