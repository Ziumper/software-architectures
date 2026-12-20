<?php

use App\Orders\Http\OrderCommandController;
use App\Orders\Http\OrderQueryController;
use Illuminate\Support\Facades\Route;

// Write side
Route::post('orders', [OrderCommandController::class, 'place']);
Route::post('orders/{orderId}/ship', [OrderCommandController::class, 'ship']);

// Read side
Route::get('customers/{customerId}/orders', [OrderQueryController::class, 'listForCustomer']);
Route::get('orders/{orderId}', [OrderQueryController::class, 'details']);
