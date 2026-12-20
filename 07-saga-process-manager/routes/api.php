<?php

use App\Sales\PlaceOrderController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::post('orders', PlaceOrderController::class);

// Where is my order? The process state answers it in one place.
Route::get('orders/{orderId}/fulfillment', fn (string $orderId) => response()->json(
    DB::table('order_fulfillment_processes')->where('order_id', $orderId)->first(),
));
