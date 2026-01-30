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
        $minPrice = null;

        // If a vendor is authenticated, use their active subscription price to exclude downgraded plans
        $vendor = auth('vendor')->user();
        if ($vendor && $vendor->activeSubscription && $vendor->activeSubscription->subscription) {
            $minPrice = (float) $vendor->activeSubscription->subscription->price;
        }

        $subscriptions = $this->service->getAllWithFeatures($minPrice);

        return response()->json([
            'code' => 200,
            'message' => 'Subscriptions fetched successfully',
            'data' => new SubscriptionResource($subscriptions),
        ]);
    }
}
