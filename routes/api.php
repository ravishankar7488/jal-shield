<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PartnerAuthController;
use App\Http\Controllers\Api\PaymentController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Partner Auth
Route::post('/partner/login/number', [PartnerAuthController::class, 'loginWithNumber']);
Route::post('/partner/login/otp', [PartnerAuthController::class, 'loginWithOtp']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/partner/profile', [PartnerAuthController::class, 'profile']);
    Route::post('/partner-logout', [PartnerAuthController::class, 'logout']);

    // Customers
    Route::post('/customers/create', [CustomerController::class, 'store']);

    // Orders
    Route::post('/orders/create', [OrderController::class, 'store']);
    Route::post('/update-order-status/{id}', [OrderController::class, 'updateStatus']);
    Route::get('/orders/list', [OrderController::class, 'index']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);

    // Payments
    Route::post('/payment/{payment_link}', [PaymentController::class, 'updatePayment']);
    
});
Route::get('/razorpay/callback', [PaymentController::class, 'callback']);