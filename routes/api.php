<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\SubscriptionController;
use App\Http\Controllers\Api\VendorAuthController;
use App\Http\Controllers\Api\CustomerAuthController;
use Illuminate\Support\Facades\Route;

// Customer Auth
Route::post('/customer/send-otp', [CustomerAuthController::class, 'sendOtp']);
Route::post('/customer/resend-otp', [CustomerAuthController::class, 'resendOtp']);
Route::post('/customer/verify-otp', [CustomerAuthController::class, 'verifyOtp']);
Route::get('/customer/google/redirect', [CustomerAuthController::class, 'redirectToGoogle']);
Route::get('/customer/google/callback', [CustomerAuthController::class, 'handleGoogleCallback']);

// Vendor Auth
Route::post('/vendor/register', [VendorAuthController::class, 'store']);
Route::post('/vendor/send-otp', [VendorAuthController::class, 'sendOtp']);
Route::post('/vendor/resend-otp', [VendorAuthController::class, 'resendOtp']);
Route::post('/vendor/verify-otp', [VendorAuthController::class, 'verifyOtp']);

// Categories
Route::get('/categories', [CategoryController::class, 'index']);

// Categories
Route::get('/subscriptions', [SubscriptionController::class, 'index']);