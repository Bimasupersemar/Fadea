<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\PaymentController;
use App\Http\Controllers\Backend\OrderController;

Route::post('/payments', [PaymentController::class, 'store']);
Route::post('/midtrans/callback', [PaymentController::class, 'midtransCallback']);
Route::get('/order/{order}/sync', [PaymentController::class, 'syncPayment']);
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::get('/api/order/{orderNumber}/sync', [OrderController::class, 'syncPayment']);
