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

    /*public function index()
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
    }*/
        public function index()
        {
            $currentSubscriptionId = null;
            $currentSubscriptionName = null;

            $vendor = auth('vendor')->user();

            if ($vendor && $vendor->activeSubscription && $vendor->activeSubscription->subscription) {

                $currentSubscriptionId   = $vendor->activeSubscription->subscription->id;
                $currentSubscriptionName = $vendor->activeSubscription->subscription->name;
            }

            $subscriptions = $this->service
                    ->getAllWithFeatures($currentSubscriptionName);

            // Tier priority
            $tiers = [
                'Silver'   => 1,
                'Gold'     => 2,
                'Platinum' => 3,
            ];

            $currentRank = $tiers[$currentSubscriptionName] ?? null;

           /* $subscriptions->each(function ($sub) use ($currentSubscriptionId, $tiers, $currentRank) {

                // Current subscribed
                $sub->is_subscribed = $sub->id == $currentSubscriptionId;

                // Upgrade flag
                if ($currentRank !== null) {

                    $subRank = $tiers[$sub->name] ?? null;

                    $sub->is_upgrade = $subRank > $currentRank;

                } else {

                    // First time user
                    $sub->is_upgrade = false;
                }
            });*/
            $subscriptions->each(function ($sub)
                use ($currentSubscriptionId, $tiers, $currentRank, $vendor) {

                // Current subscribed
                $sub->is_subscribed = $sub->id == $currentSubscriptionId;

                // Upgrade flag
                if ($currentRank !== null) {

                    $subRank = $tiers[$sub->name] ?? null;

                    $sub->is_upgrade = $subRank > $currentRank;

                    // Calculate prorated price
                    if ($sub->is_upgrade) {

                        $sub->payable_price = app('App\Services\SubscriptionService')
                            ->calculateUpgradePrice($vendor, $sub);

                    } else {
                        $sub->payable_price = null;
                    }

                } else {

                    $sub->is_upgrade = false;
                    $sub->payable_price = $sub->price; // full price
                }
            });
        // dd($subscriptions);
            return response()->json([
                'code'    => 200,
                'message' => 'Subscriptions fetched successfully',
                'data'    => new SubscriptionResource($subscriptions),
            ]);
        }

}
