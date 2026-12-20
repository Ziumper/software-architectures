<?php

use App\Orders\Http\OrderController;
use Illuminate\Support\Facades\Route;

Route::post('orders', [OrderController::class, 'place']);
Route::post('orders/{orderId}/lines', [OrderController::class, 'addLine']);
Route::post('orders/{orderId}/discount', [OrderController::class, 'applyDiscount']);
Route::post('orders/{orderId}/payment', [OrderController::class, 'pay']);
Route::get('orders/{orderId}/history', [OrderController::class, 'history']);
Route::get('orders/{orderId}/at', [OrderController::class, 'stateAt']);
