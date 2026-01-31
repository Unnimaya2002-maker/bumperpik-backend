<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SubscriptionResource;
use App\Services\SubscriptionService;

class SubscriptionController extends Controller
{
    protected $service;

    public function __construct(SubscriptionService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $currentSubscriptionId = null;
        $currentSubscriptionName = null;

        // If a vendor is authenticated, use their active subscription to exclude downgraded plans
        $vendor = auth('vendor')->user();
        if ($vendor && $vendor->activeSubscription && $vendor->activeSubscription->subscription) {
            $currentSubscriptionId = $vendor->activeSubscription->subscription->id;
            $currentSubscriptionName = $vendor->activeSubscription->subscription->name;
        }

        $subscriptions = $this->service->getAllWithFeatures($currentSubscriptionName);

        // mark subscribed package for the authenticated user (if any)
        if ($currentSubscriptionId) {
            $subscriptions->each(function ($sub) use ($currentSubscriptionId) {
                $sub->is_subscribed = $sub->id == $currentSubscriptionId;
            });
        }

        return response()->json([
            'code' => 200,
            'message' => 'Subscriptions fetched successfully',
            'data' => new SubscriptionResource($subscriptions),
        ]);
    }
}
