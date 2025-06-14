<?php

use App\Http\Controllers\Api\CartOfferController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OfferController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\SubscriptionController;
use App\Http\Controllers\Api\VendorAuthController;
use App\Http\Controllers\Api\CustomerAuthController;
use App\Http\Controllers\Api\VendorController;
use Illuminate\Support\Facades\Route;

// Categories
Route::get('/categories', [CategoryController::class, 'index']);

// Subscriptions
Route::get('/subscriptions', [SubscriptionController::class, 'index']);

Route::prefix('vendor')->group(function () {

    // Vendor Auth
    Route::post('/register', [VendorAuthController::class, 'store']);
    Route::post('/send-otp', [VendorAuthController::class, 'sendOtp']);
    Route::post('/resend-otp', [VendorAuthController::class, 'resendOtp']);
    Route::post('/verify-otp', [VendorAuthController::class, 'verifyOtp']);
    Route::post('/auth-google', [VendorAuthController::class, 'authGoogle']);

    Route::middleware('auth:vendor')->group(function () {
        Route::post('/select-subscription', [VendorAuthController::class, 'selectSubscription']);
        Route::post('/registration-confirm', [VendorAuthController::class, 'registrationConfirm']);

        // Offers
        Route::get('/offers', [OfferController::class, 'index']);
        Route::post('/offers-store', [OfferController::class, 'store']);
        Route::get('/offers-show/{id}', [OfferController::class, 'show']);
        Route::post('/offers-update/{id}', [OfferController::class, 'update']);
        Route::post('/offers-destroy/{id}', [OfferController::class, 'destroy']);
        Route::post('offer-medias/destroy', [OfferController::class, 'deleteMultipleMedia']);

        // Offer Redeem
        Route::post('/cart-offers/details', [CartOfferController::class, 'availOfferDetails']);
        Route::get('/cart-offers/redeem/{id}', [CartOfferController::class, 'redeem']);
    });
});

Route::prefix('customer')->group(function () {

    // Customer Auth
    Route::post('/send-otp', [CustomerAuthController::class, 'sendOtp']);
    Route::post('/resend-otp', [CustomerAuthController::class, 'resendOtp']);
    Route::post('/verify-otp', [CustomerAuthController::class, 'verifyOtp']);
    Route::post('/auth-google', [CustomerAuthController::class, 'authGoogle']);

    Route::middleware('auth:customer')->group(function () {

        // Search
        Route::post('/search', [SearchController::class, 'index']);

        // Offers
        Route::get('/offers', [OfferController::class, 'customeroffers']);
        Route::get('/offers-details/{id}', [OfferController::class, 'show']);

        // Cart Offer
        Route::get('/cart-offers', [CartOfferController::class, 'index']);
        Route::post('/cart-offers/create', [CartOfferController::class, 'create']);
        Route::get('/cart-offers/delete/{id}', [CartOfferController::class, 'delete']);
    });
});