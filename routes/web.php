<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\ContestController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\BroadcastController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\AdsPackageController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\NotificationTemplateController;

Auth::routes(['register' => false]);

Route::middleware('auth')->group(function () {
    Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('dashboard');
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'index'])->name('profile');
    Route::put('/profile/update', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

    // Complaints
    Route::get('/complaints', [ComplaintController::class, 'index'])->name('complaints.index')->middleware('can:complaint list');
    Route::patch('/complaints/{complaint}/reply', [ComplaintController::class, 'reply'])->name('complaints.reply')->middleware('can:complaint edit');

    // Contests
    Route::get('/contests', [ContestController::class, 'index'])->name('contests.index')->middleware('can:contest list');
    Route::delete('/contests/{contest}', [ContestController::class, 'destroy'])->name('contests.destroy')->middleware('can:contest delete');
    Route::post('/contests/approval-update', [ContestController::class, 'approvalUpdate'])->name('contests.approval-update')->middleware('can:contest edit');

    // Broadcasts
    Route::get('/broadcasts', [BroadcastController::class, 'index'])->name('broadcasts.index')->middleware('can:broadcast list');
    Route::get('/broadcasts/create', [BroadcastController::class, 'create'])->name('broadcasts.create')->middleware('can:broadcast create');
    Route::post('/broadcasts', [BroadcastController::class, 'store'])->name('broadcasts.store')->middleware('can:broadcast create');

    // Banner
    Route::get('/banners', [BannerController::class, 'index'])->name('banners.index')->middleware('can:banner list');
    Route::get('/banners/create', [BannerController::class, 'create'])->name('banners.create')->middleware('can:banner create');
    Route::post('/banners', [BannerController::class, 'store'])->name('banners.store')->middleware('can:banner create');
    Route::get('/banners/{banner}', [BannerController::class, 'show'])->name('banners.show')->middleware('can:banner view');
    Route::get('/banners/{banner}/edit', [BannerController::class, 'edit'])->name('banners.edit')->middleware('can:banner edit');
    Route::put('/banners/{banner}', [BannerController::class, 'update'])->name('banners.update')->middleware('can:banner edit');
    Route::post('/banners/status-update', [BannerController::class, 'statusUpdate'])->name('banners.status-update')->middleware('can:banner edit');
    Route::delete('/banners/{banner}', [BannerController::class, 'destroy'])->name('banners.destroy')->middleware('can:banner delete');

    // Reports
    Route::get('/report/vendors', [ReportController::class, 'vendors'])->name('report.vendors')->middleware('can:vendor list');
    Route::get('/report/customers', [ReportController::class, 'customers'])->name('report.customers')->middleware('can:customer list');
    Route::get('/report/offers', [ReportController::class, 'offers'])->name('report.offers')->middleware('can:offer list');
    Route::get('/report/campaigns', [ReportController::class, 'campaigns'])->name('report.campaigns')->middleware('can:campaign list');
    Route::get('/report/events', [ReportController::class, 'events'])->name('report.events')->middleware('can:event list');
    Route::get('/report/ads', [ReportController::class, 'ads'])->name('report.ads')->middleware('can:ad list');

    // Notifications Template
    Route::get('/notifications-templates', [NotificationTemplateController::class, 'index'])->name('notifications-templates.index')->middleware('can:notifications-templates list');
    Route::get('/notifications-templates/create', [NotificationTemplateController::class, 'create'])->name('notifications-templates.create')->middleware('can:notifications-templates create');
    Route::post('/notifications-templates', [NotificationTemplateController::class, 'store'])->name('notifications-templates.store')->middleware('can:notifications-templates create');
    Route::get('/notifications-templates/{faq}', [NotificationTemplateController::class, 'show'])->name('notifications-templates.show')->middleware('can:notifications-templates view');
    Route::get('/notifications-templates/{faq}/edit', [NotificationTemplateController::class, 'edit'])->name('notifications-templates.edit')->middleware('can:notifications-templates edit');
    Route::put('/notifications-templates/{faq}', [NotificationTemplateController::class, 'update'])->name('notifications-templates.update')->middleware('can:notifications-templates edit');
    Route::delete('/notifications-templates/{faq}', [NotificationTemplateController::class, 'destroy'])->name('notifications-templates.destroy')->middleware('can:notifications-templates delete');

    // Tickets
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index')->middleware('can:ticket list');
    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create')->middleware('can:ticket create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store')->middleware('can:ticket create');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show')->middleware('can:ticket view');
    Route::get('/tickets/{ticket}/edit', [TicketController::class, 'edit'])->name('tickets.edit')->middleware('can:ticket edit');
    Route::put('/tickets/{ticket}', [TicketController::class, 'update'])->name('tickets.update')->middleware('can:ticket edit');
    Route::delete('/ticket-message/{message}', [TicketController::class, 'destroy'])->name('ticket-message.destroy')->middleware('can:ticket delete');
    Route::put('/tickets/{ticket}/close', [TicketController::class, 'close'])->name('tickets.close');

    // FAQs
    Route::get('/faqs', [FaqController::class, 'index'])->name('faqs.index')->middleware('can:faq list');
    Route::get('/faqs/create', [FaqController::class, 'create'])->name('faqs.create')->middleware('can:faq create');
    Route::post('/faqs', [FaqController::class, 'store'])->name('faqs.store')->middleware('can:faq create');
    Route::get('/faqs/{faq}', [FaqController::class, 'show'])->name('faqs.show')->middleware('can:faq view');
    Route::get('/faqs/{faq}/edit', [FaqController::class, 'edit'])->name('faqs.edit')->middleware('can:faq edit');
    Route::put('/faqs/{faq}', [FaqController::class, 'update'])->name('faqs.update')->middleware('can:faq edit');
    Route::delete('/faqs/{faq}', [FaqController::class, 'destroy'])->name('faqs.destroy')->middleware('can:faq delete');

    //Ads
    Route::get('/ads', [AdController::class, 'index'])->name('ads.index')->middleware('can:ad list');
    Route::delete('/ads/{adsPackage}', [AdController::class, 'destroy'])->name('ads.destroy')->middleware('can:ad delete');
    Route::post('/ads/approval-update', [AdController::class, 'approvalUpdate'])->name('ads.approval-update')->middleware('can:ad edit');
    Route::post('/ads/status-update', [AdController::class, 'statusUpdate'])->name('ads.status-update')->middleware('can:ad edit');

    //Events
    Route::get('/events', [EventController::class, 'index'])->name('events.index')->middleware('can:event list');
    Route::get('/events/city', [EventController::class, 'cityEvents'])->name('events.city')->middleware('can:event list');
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create')->middleware('can:event create');
    Route::post('/events', [EventController::class, 'store'])->name('events.store')->middleware('can:event create');
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit')->middleware('can:event edit');
    Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update')->middleware('can:event edit');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy')->middleware('can:event delete');
    Route::post('/events/approval-update', [EventController::class, 'approvalUpdate'])->name('events.approval-update')->middleware('can:event edit');
    Route::post('/events/status-update', [EventController::class, 'statusUpdate'])->name('events.status-update')->middleware('can:event edit');

    // Subscription
    Route::get('/subscriptions', [SubscriptionController::class, 'index'])->name('subscriptions.index')->middleware('can:subscription list');
    Route::get('/subscriptions/create', [SubscriptionController::class, 'create'])->name('subscriptions.create')->middleware('can:subscription create');
    Route::post('/subscriptions', [SubscriptionController::class, 'store'])->name('subscriptions.store')->middleware('can:subscription create');
    Route::get('/subscriptions/{subscription}', [SubscriptionController::class, 'show'])->name('subscriptions.show')->middleware('can:subscription view');
    Route::get('/subscriptions/{subscription}/edit', [SubscriptionController::class, 'edit'])->name('subscriptions.edit')->middleware('can:subscription edit');
    Route::put('/subscriptions/{subscription}', [SubscriptionController::class, 'update'])->name('subscriptions.update')->middleware('can:subscription edit');
    Route::delete('/subscriptions/{subscription}', [SubscriptionController::class, 'destroy'])->name('subscriptions.destroy')->middleware('can:subscription delete');

    //ads packages
    Route::get('/ads-packages', [AdsPackageController::class, 'index'])->name('ads-packages.index')->middleware('can:ads-packages list');
    Route::get('/ads-packages/create', [AdsPackageController::class, 'create'])->name('ads-packages.create')->middleware('can:ads-packages create');
    Route::post('/ads-packages', [AdsPackageController::class, 'store'])->name('ads-packages.store')->middleware('can:ads-packages create');
    Route::get('/ads-packages/{adsPackage}/edit', [AdsPackageController::class, 'edit'])->name('ads-packages.edit')->middleware('can:ads-packages edit');
    Route::put('/ads-packages/{adsPackage}', [AdsPackageController::class, 'update'])->name('ads-packages.update')->middleware('can:ads-packages edit');
    Route::delete('/ads-packages/{adsPackage}', [AdsPackageController::class, 'destroy'])->name('ads-packages.destroy')->middleware('can:ads-packages delete');

    // Offers
    Route::get('/offers', [OfferController::class, 'index'])->name('offers.index')->middleware('can:offer list');
    Route::delete('/offers/{offer}', [OfferController::class, 'destroy'])->name('offers.destroy')->middleware('can:offer delete');
    Route::post('/offers/approval-update', [OfferController::class, 'approvalUpdate'])->name('offers.approval-update')->middleware('can:offer edit');

    //campaigns
    Route::get('/campaigns', [CampaignController::class, 'index'])->name('campaign.index')->middleware('can:campaign list');
    Route::delete('/campaigns/{campaign}', [CampaignController::class, 'destroy'])->name('campaign.destroy')->middleware('can:campaign delete');
    Route::post('/campaigns/approval-update', [CampaignController::class, 'approvalUpdate'])->name('campaign.approval-update')->middleware('can:campaign edit');

    // Categories
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index')->middleware('can:category list');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create')->middleware('can:category create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store')->middleware('can:category create');
    Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show')->middleware('can:category view');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit')->middleware('can:category edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update')->middleware('can:category edit');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy')->middleware('can:category delete');

    // Customers
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index')->middleware('can:customer list');
    Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create')->middleware('can:customer create');
    Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store')->middleware('can:customer create');
    Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show')->middleware('can:customer view');
    Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit')->middleware('can:customer edit');
    Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update')->middleware('can:customer edit');
    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy')->middleware('can:customer delete');
    Route::post('/customers/status-update', [CustomerController::class, 'statusUpdate'])->name('customers.status-update')->middleware('can:customer edit');

    // Vendors
    Route::get('/vendors', [VendorController::class, 'index'])->name('vendors.index')->middleware('can:vendor list');
    Route::get('/vendors/create', [VendorController::class, 'create'])->name('vendors.create')->middleware('can:vendor create');
    Route::post('/vendors', [VendorController::class, 'store'])->name('vendors.store')->middleware('can:vendor create');
    Route::get('/vendors/{vendor}', [VendorController::class, 'show'])->name('vendors.show')->middleware('can:vendor view');
    Route::get('/vendors/{vendor}/edit', [VendorController::class, 'edit'])->name('vendors.edit')->middleware('can:vendor edit');
    Route::put('/vendors/{vendor}', [VendorController::class, 'update'])->name('vendors.update')->middleware('can:vendor edit');
    Route::delete('/vendors/{vendor}', [VendorController::class, 'destroy'])->name('vendors.destroy')->middleware('can:vendor delete');
    Route::post('/vendors/status-update', [VendorController::class, 'statusUpdate'])->name('vendors.status-update')->middleware('can:vendor edit');
    Route::post('/vendors/approval-update', [VendorController::class, 'approvalUpdate'])->name('vendors.approval-update')->middleware('can:vendor edit');

    // Users
    Route::get('/users', [UserController::class, 'index'])->name('users.index')->middleware('can:user list');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create')->middleware('can:user create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store')->middleware('can:user create');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show')->middleware('can:user view');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit')->middleware('can:user edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update')->middleware('can:user edit');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy')->middleware('can:user delete');

    // Roles
    Route::get('/roles', [RoleController::class, 'index'])->name('roles.index')->middleware('can:role list');
    Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create')->middleware('can:role create');
    Route::post('/roles', [RoleController::class, 'store'])->name('roles.store')->middleware('can:role create');
    Route::get('/roles/{role}', [RoleController::class, 'show'])->name('roles.show')->middleware('can:role view');
    Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit')->middleware('can:role edit');
    Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update')->middleware('can:role edit');
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy')->middleware('can:role delete');

    // Mark All Notifications To Read
    Route::get('/admin/notifications/mark-all-read', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    })->name('admin.notifications.markRead');

});
