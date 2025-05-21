<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\VendorController;
use App\Http\Controllers\Api\CustomerAuthController;

Route::post('/customer/send-otp', [CustomerAuthController::class, 'sendOtp']);
Route::post('/customer/resend-otp', [CustomerAuthController::class, 'resendOtp']);
Route::post('/customer/verify-otp', [CustomerAuthController::class, 'verifyOtp']);
Route::get('/customer/google/redirect', [CustomerAuthController::class, 'redirectToGoogle']);
Route::get('/customer/google/callback', [CustomerAuthController::class, 'handleGoogleCallback']);
Route::post('/vendor/register', [VendorController::class, 'store']);