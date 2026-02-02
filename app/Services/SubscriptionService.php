<?php

namespace App\Services;

use App\Models\Subscription;
use Carbon\Carbon;

class SubscriptionService
{
   /* public function getAllWithFeatures(?string $currentSubscriptionName = null)
    {
        $query = Subscription::with(['features:id,name,type'])->orderBy('id');

        if (!is_null($currentSubscriptionName)) {
            // Define tier order (lower => lower tier). Adjust or extend as needed.
            $tiers = [
                'Silver' => 1,
                'Gold' => 2,
                'Platinum' => 3,
            ];

            $currentNameNormalized = trim($currentSubscriptionName);
            $currentRank = $tiers[$currentNameNormalized] ?? null;

            if (!is_null($currentRank)) {
                // Build allowed names: those with rank >= currentRank
                $allowed = array_filter($tiers, function ($rank) use ($currentRank) {
                    return $rank >= $currentRank;
                });

                $allowedNames = array_keys($allowed);

                $query->whereIn('name', $allowedNames);
            }
            // If current subscription name not in tier map, fall back to no filtering
        }

        return $query->get();
    }*/
        public function getAllWithFeatures(?string $currentSubscriptionName = null)
        {
            $tiers = [
                'Silver'   => 1,
                'Gold'     => 2,
                'Platinum' => 3,
            ];

            $query = Subscription::with(['features:id,name,type'])
                        ->orderBy('id');

            // If user has active subscription
            if (!empty($currentSubscriptionName)) {

                $currentName = trim($currentSubscriptionName);
                $currentRank = $tiers[$currentName] ?? null;

                if ($currentRank !== null) {

                    // Only current + higher plans
                    $allowedNames = collect($tiers)
                        ->filter(function ($rank) use ($currentRank) {
                            return $rank >= $currentRank;
                        })
                        ->keys()
                        ->toArray();

                    $query->whereIn('name', $allowedNames);
                }
            }

            return $query->get();
        }
/*Monthwise deduction for upgrade price calculation
        public function calculateUpgradePrice($vendor, $newSubscription)
        {
            $active = $vendor->activeSubscription;

            // No active plan → full price
            if (!$active) {
                return $newSubscription->price;
            }

            $start = Carbon::parse($active->start_date);
            $end   = Carbon::parse($active->end_date);
            $now   = Carbon::now();

            // Expired plan → full price
            if ($now->gte($end)) {
                return $newSubscription->price;
            }

            // Total days
            $totalDays = $start->diffInDays($end);

            // Used days
            $usedDays = $start->diffInDays($now);

            // ✅ Convert days → months (round UP)
            $totalMonths = ceil($totalDays / 30);
            $usedMonths  = ceil($usedDays / 30);

            // Remaining months
            $remainingMonths = max($totalMonths - $usedMonths, 0);

            // Old plan monthly price
            $oldMonthlyPrice = (float)$active->subscription->price / $totalMonths;

            // Remaining value
            $remainingAmount = $oldMonthlyPrice * $remainingMonths;

            // Payable amount
            $payable = (float)$newSubscription->price - $remainingAmount;

            return max(number_format($payable, 2, '.', ''), 0);
        }
*/
        //day wise calculation for upgrade price
        public function calculateUpgradePrice($vendor, $newSubscription)
        {
            $active = $vendor->activeSubscription;

            // If no active plan → full price
            if (!$active) {
                return $newSubscription->price;
            }

            $start = Carbon::parse($active->start_date);
            $end   = Carbon::parse($active->end_date);
            $now   = Carbon::now();

            // Expired plan
            if ($now->gte($end)) {
                return $newSubscription->price;
            }

            // Total days
            $totalDays = $start->diffInDays($end);

            // Used days
            $usedDays = $start->diffInDays($now);

            // Remaining days
            $remainingDays = max($totalDays - $usedDays, 0);
            // dd( $remainingDays);
            // Old plan daily price
            //$oldDailyPrice = (int)$active->subscription->price / $totalDays;
            $oldDailyPrice = (float)$active->subscription->price / $totalDays;
            // Remaining value
            $remainingAmount = $oldDailyPrice * $remainingDays;

            // New plan payable
            $payable = $newSubscription->price - $remainingAmount;
            // dd($usedDays, $totalDays, $remainingDays,$active->subscription->price, $oldDailyPrice,$remainingAmount,$payable,max(round($payable, 2), 0));
             return max((int) round($payable), 0);
        }

}
