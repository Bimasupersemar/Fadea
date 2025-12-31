<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\AuthController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\PaymentController;
use App\Http\Controllers\Backend\OrderController;
use App\Models\Order;

// ===================================================
// 🌐 FRONTEND ROUTES
// ===================================================
Route::get('/', [ProductController::class, 'landing'])->name('frontend.landingpage');
Route::get('/check-voucher', [ProductController::class, 'checkVoucher'])->name('check.voucher');

// ===================================================
// 💳 PAYMENT & MIDTRANS ROUTES
// ===================================================
Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
Route::post('/midtrans/callback', [PaymentController::class, 'midtransCallback'])->name('midtrans.callback');

Route::get('/payment/finish/{order_number}', [PaymentController::class, 'finish'])->name('payment.finish');
Route::get('/payment/success', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/payment/failed', [PaymentController::class, 'failed'])->name('payment.failed');
Route::get('/payment/error', [PaymentController::class, 'error'])->name('payment.error');

// ===================================================
// 🧾 ORDER ROUTES
// ===================================================
Route::post('/order/store', [OrderController::class, 'store'])->name('order.store');
Route::post('/order/cancel/{orderNumber}', [OrderController::class, 'cancel']);
Route::get('/order/check/{orderNumber}', [OrderController::class, 'checkOrder'])->name('order.check');
Route::post('/order/recreate-payment', [OrderController::class, 'recreatePayment']);


Route::patch('/order/{orderNumber}/confirm', [OrderController::class, 'confirm'])
    ->name('order.confirm');


Route::get('/my-orders', [OrderController::class, 'myOrders'])
    ->middleware('auth')
    ->name('order.my');

Route::get('/orders', [OrderController::class, 'index'])->name('order.index');

// ===================================================
// 🔐 AUTH ROUTES
// ===================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===================================================
// 🔒 BACKEND ROUTES (HARUS LOGIN DULU)
// ===================================================
Route::middleware(['web', 'auth'])->prefix('backend')->group(function () {
    // Static Pages
    Route::view('/home', 'backend.home');
    Route::view('/order', 'backend.order.index');
    Route::post('/admin/orders/{id}/complete', function ($id) {
    Order::where('id', $id)->update([
        'order_status' => 'completed'
    ]);

    return response()->json(['success' => true]);
});

    Route::get('/customer', [OrderController::class, 'customers'])->name('customer.index');
    Route::view('/analytics', 'backend.analytics.index');
    Route::view('/settings', 'backend.settings.index');

    // Product Routes
    Route::get('/product', [ProductController::class, 'index'])->name('backend.product.index');
    Route::post('/product', [ProductController::class, 'store'])->name('backend.product.store');
    Route::get('/product/{id}/edit', [ProductController::class, 'edit'])->name('backend.product.edit');
    Route::put('/product/{id}', [ProductController::class, 'update'])->name('backend.product.update');
    Route::delete('/product/{id}', [ProductController::class, 'destroy'])->name('backend.product.destroy');

    // Customer
    
    // Voucher Routes
    Route::post('/product/voucher', [ProductController::class, 'storeVoucher'])->name('backend.product.voucher.store');
    Route::delete('/product/voucher/{id}', [ProductController::class, 'destroyVoucher'])->name('backend.product.voucher.destroy');

    // Category Routes
    Route::get('/categories', [CategoryController::class, 'index'])->name('backend.categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('backend.categories.store');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('backend.categories.update');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('backend.categories.destroy');
});
