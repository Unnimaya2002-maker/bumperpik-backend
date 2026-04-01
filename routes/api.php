<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AdsController;
use App\Http\Controllers\Api\FaqController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\OfferController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\TicketController;
use App\Http\Controllers\Api\BannerController;
use App\Http\Controllers\Api\VendorController;
use App\Http\Controllers\Api\ContestController;
use App\Http\Controllers\Api\CampaignController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\FavouriteController;
use App\Http\Controllers\Api\CartOfferController;
use App\Http\Controllers\Api\VendorAuthController;
use App\Http\Controllers\Api\AdsPackageController;
use App\Http\Controllers\Api\ScratchCardController;
use App\Http\Controllers\Api\SubscriptionController;
use App\Http\Controllers\Api\CustomerAuthController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PromotionReviewController;
use App\Http\Controllers\Api\CampaignRegisterController;
use App\Http\Controllers\Api\ContestSubmissionController;
use App\Http\Controllers\Api\ContestRegistrationController;

// Categories
Route::get('/categories', [CategoryController::class, 'index']);

// Subscriptions
Route::get('/subscriptions', [SubscriptionController::class, 'index']);

// Banner
Route::get('/banners', [BannerController::class, 'index']);

// Ads Packages
Route::get('/ads-packages', [AdsPackageController::class, 'index']);

Route::prefix('vendor')->group(function () {

    // Vendor Auth
    Route::post('/register', [VendorAuthController::class, 'store']);
    Route::post('/send-otp', [VendorAuthController::class, 'sendOtp']);
    Route::post('/resend-otp', [VendorAuthController::class, 'resendOtp']);
    Route::post('/verify-otp', [VendorAuthController::class, 'verifyOtp']);
    Route::post('/auth-google', [VendorAuthController::class, 'authGoogle']);
    Route::get('/refresh-token', [VendorAuthController::class, 'refresh']);

    Route::middleware('auth:vendor')->group(function () {

        Route::get('vendor-dashboard', [VendorAuthController::class, 'vendorDashboard']);

        Route::post('/device-token/update', [VendorAuthController::class, 'deviceTokenUpdate']);
        Route::get('/counts', [VendorAuthController::class, 'getCounts']);
        Route::get('/notifications', [NotificationController::class, 'index']);
        Route::post('/notifications/destroy', [NotificationController::class, 'destroy']);
        Route::post('/notifications/destroy/all', [NotificationController::class, 'destroyAll']);

        Route::post('/select-subscription', [VendorAuthController::class, 'selectSubscription']);
        Route::post('/upgrade-subscription', [VendorAuthController::class, 'upgradeSubscription']);
        Route::post('/registration-confirm', [VendorAuthController::class, 'registrationConfirm']);
        Route::post('/subscribe-ads-subscription', [VendorAuthController::class, 'subscribeAdsSubscription']);

        // Profile
        Route::get('/profile', [VendorController::class, 'index']);
        Route::post('/profile/update', [VendorController::class, 'update']);
        Route::post('/profile/delete', [VendorController::class, 'delete']);
        Route::get('/ads-packages/active', [AdsPackageController::class, 'active']);

        // Tickets
        Route::get('/tickets', [TicketController::class, 'index']);
        Route::post('/tickets/store', [TicketController::class, 'store']);
        Route::get('/tickets/{id}', [TicketController::class, 'show']);
        Route::post('/tickets/{id}/reply', [TicketController::class, 'reply']);

        // FAQs
        Route::get('/faqs', [FaqController::class, 'index']);

        Route::middleware(['check.adSubscription'])->group(function () {
            //vedor Ads
            Route::get('/vendor-ads', [AdsController::class, 'index']);
            Route::post('/vendor-ads/store', [AdsController::class, 'store']);
            Route::get('/vendor-ads/show/{id}', [AdsController::class, 'show']);
            Route::post('/vendor-ads/update/{id}', [AdsController::class, 'update']);
            Route::get('/vendor-ads/destroy/{id}', [AdsController::class, 'destroy']);
        });

        Route::middleware(['check.subscription'])->group(function () {
            // Event
            Route::get('/events', [EventController::class, 'index']);
            Route::post('/events/store', [EventController::class, 'store']);
            Route::get('/events/show/{id}', [EventController::class, 'show']);
            Route::post('/events/update/{id}', [EventController::class, 'update']);
            Route::post('/events/destroy/{id}', [EventController::class, 'destroy']);

            // Campaigns
            Route::get('/campaigns', [CampaignController::class, 'index']);
            Route::post('/campaigns/store', [CampaignController::class, 'store']);
            Route::get('/campaigns/show/{id}', [CampaignController::class, 'show']);
            Route::post('/campaigns/update/{id}', [CampaignController::class, 'update']);
            Route::post('/campaigns/destroy/{id}', [CampaignController::class, 'destroy']);

            // Offers
            Route::get('/offers', [OfferController::class, 'index']);
            Route::post('/offers-store', [OfferController::class, 'store']);
            Route::get('/offers-show/{id}', [OfferController::class, 'show']);
            Route::get('/offers-details/{id}', [OfferController::class, 'details']);
            Route::post('/offers-update/{id}', [OfferController::class, 'update']);
            Route::post('/offers-destroy/{id}', [OfferController::class, 'destroy']);
            Route::post('offer-medias/destroy', [OfferController::class, 'deleteMultipleMedia']);
            Route::get('/offers-history/{id}', [OfferController::class, 'history']);

            // Scratch Card
            Route::get('/scratch-cards', [ScratchCardController::class, 'index']);
            Route::post('/scratch-cards/store', [ScratchCardController::class, 'store']);
            Route::get('/scratch-cards/show/{id}', [ScratchCardController::class, 'show']);
            Route::post('/scratch-cards/update/{id}', [ScratchCardController::class, 'update']);
            Route::post('/scratch-cards/destroy/{id}', [ScratchCardController::class, 'destroy']);
            Route::post('scratch-cards-medias/destroy', [ScratchCardController::class, 'deleteMultipleMedia']);

            // Contest
            Route::get('/contests', [ContestController::class, 'index']);
            Route::post('contests/winners/create', [ContestRegistrationController::class, 'winners']);
            Route::post('/contests/store', [ContestController::class, 'store']);
            Route::get('/contests/show/{id}', [ContestController::class, 'show']);
            Route::post('/contests/update/{id}', [ContestController::class, 'update']);
            Route::post('/contests/destroy/{id}', [ContestController::class, 'destroy']);
            Route::post('contests-medias/destroy', [ContestController::class, 'deleteMultipleMedia']);

            // Offer Redeem
            Route::post('/cart-offers/details', [CartOfferController::class, 'availOfferDetails']);
            Route::post('/cart-offers/redeem', [CartOfferController::class, 'redeem']);
            Route::post('/cart-offers/reminder', [CartOfferController::class, 'reminder']);
        });
    });
});

Route::prefix('customer')->group(function () {

    // Customer Auth
    Route::post('/send-otp', [CustomerAuthController::class, 'sendOtp']);
    Route::post('/resend-otp', [CustomerAuthController::class, 'resendOtp']);
    Route::post('/verify-otp', [CustomerAuthController::class, 'verifyOtp']);
    Route::post('/auth-google', [CustomerAuthController::class, 'authGoogle']);
    Route::get('/refresh-token', [CustomerAuthController::class, 'refresh']);

    Route::middleware(['auth:customer', 'check.customer.status'])->group(function () {

        Route::post('/device-token/update', [CustomerAuthController::class, 'deviceTokenUpdate']);
        Route::get('/notifications', [NotificationController::class, 'index']);
        Route::post('/notifications/destroy', [NotificationController::class, 'destroy']);
        Route::post('/notifications/destroy/all', [NotificationController::class, 'destroyAll']);

        // Profile
        Route::get('/profile', [CustomerController::class, 'index']);
        Route::post('/profile/update', [CustomerController::class, 'update']);
        Route::post('/profile/delete', [CustomerController::class, 'delete']);
        Route::post('/location/update', [CustomerController::class, 'locationUpdate']);
        Route::get('/counts', [CustomerController::class, 'getCounts']);

        // Tickets
        Route::get('/tickets', [TicketController::class, 'index']);
        Route::post('/tickets/store', [TicketController::class, 'store']);
        Route::get('/tickets/{id}', [TicketController::class, 'show']);
        Route::post('/tickets/{id}/reply', [TicketController::class, 'reply']);

        // FAQs
        Route::get('/faqs', [FaqController::class, 'index']);

        // Favourite
        Route::post('/favourites/toggle', [FavouriteController::class, 'toggleFavourite']);
        Route::get('/favourites/my', [FavouriteController::class, 'myFavourites']);

        // Review
        Route::get('/promotion-reviews', [PromotionReviewController::class, 'index']);
        Route::post('/promotion-reviews/store', [PromotionReviewController::class, 'store']);
        Route::get('/promotion-reviews/show/{id}', [PromotionReviewController::class, 'show']);
        Route::post('/promotion-reviews/update/{id}', [PromotionReviewController::class, 'update']);
        Route::post('/promotion-reviews/destroy/{id}', [PromotionReviewController::class, 'destroy']);

        // Events
        Route::get('/events', [EventController::class, 'customerIndex']);
        Route::get('/events/city', [EventController::class, 'customerCity']);
        Route::get('/events-details/{id}', [EventController::class, 'show']);

        // Campaign Register
        Route::get('/campaign-registers', [CampaignRegisterController::class, 'index']);
        Route::post('/campaign-registers/store', [CampaignRegisterController::class, 'store']);
        Route::post('/campaign-registers/destroy/{id}', [CampaignRegisterController::class, 'destroy']);

        // Campaigns
        Route::get('/campaigns', [CampaignController::class, 'customerIndex']);

        // Search
        Route::get('/trending-searches', [SearchController::class, 'index']);

        // Offers
        Route::post('/offers', [OfferController::class, 'customeroffers']);
        Route::get('/offers-details/{id}', [OfferController::class, 'show']);
        Route::get('/offers-history', [OfferController::class, 'customerHistory']);

        // Cart Offer
        Route::get('/cart-offers', [CartOfferController::class, 'index']);
        Route::post('/cart-offers/create', [CartOfferController::class, 'create']);
        Route::get('/cart-offers/delete/{id}', [CartOfferController::class, 'delete']);

        Route::get('/contests', [ContestController::class, 'customercontests']);
        Route::get('/contests/{id}', [ContestController::class, 'show']);
        Route::post('/contests/withdraw', [ContestController::class, 'withdrawContest']);

        // Contest Registeration
        Route::get('/contest-registerations', [ContestRegistrationController::class, 'index']);
        Route::post('/contest-registerations/create', [ContestRegistrationController::class, 'create']);
        Route::get('/contest-registerations/delete/{id}', [ContestRegistrationController::class, 'delete']);

        // Contest Submissions
        Route::get('/contest-submissions', [ContestSubmissionController::class, 'index']);
        Route::post('/contest-submissions/create', [ContestSubmissionController::class, 'create']);
        Route::get('/contest-submissions/delete/{id}', [ContestSubmissionController::class, 'delete']);

        // Report
        Route::get('/reports', [ReportController::class, 'index']);
        Route::post('/reports/store', [ReportController::class, 'store']);
        Route::get('/reports/{id}/show', [ReportController::class, 'show']);
    });
});
