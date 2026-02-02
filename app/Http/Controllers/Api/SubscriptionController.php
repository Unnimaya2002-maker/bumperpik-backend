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

            $periodRanks = [
                'monthly'   => 1,
                'quarterly' => 2, // safety
                'annually'  => 3,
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
            $currentPeriod = null;

            if ($vendor && $vendor->activeSubscription) {
                $currentPeriod = $vendor->activeSubscription->subscription->time_period;
            }
            /*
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
            */
            $subscriptions->each(function ($sub)
                use (
                    $currentSubscriptionId,
                    $tiers,
                    $currentRank,
                    $vendor,
                    $currentPeriod,
                    $periodRanks
                ) {

                // Current plan
                $sub->is_subscribed = $sub->id == $currentSubscriptionId;

                $sub->is_upgrade = false;
                $sub->payable_price = null;

                if ($currentRank !== null && $currentPeriod !== null) {

                    $subRank = $tiers[$sub->name] ?? null;

                    $currentPeriodRank = $periodRanks[$currentPeriod] ?? null;
                    $subPeriodRank     = $periodRanks[$sub->time_period] ?? null;

                    // ✅ Upgrade Conditions
                    $isHigherPlan   = $subRank > $currentRank;
                    $isLongerPeriod = ($subRank == $currentRank)
                                    && ($subPeriodRank > $currentPeriodRank);

                    if ($isHigherPlan || $isLongerPeriod) {

                        $sub->is_upgrade = true;

                        // Prorated price
                        $sub->payable_price = app('App\Services\SubscriptionService')
                            ->calculateUpgradePrice($vendor, $sub);

                    }

                } else {

                    // Fresh user
                    $sub->is_upgrade = false;
                    $sub->payable_price = $sub->price;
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
