<?php

namespace App\Services;

use App\Models\AdsPackage;
use App\Models\SubscribeAdsSubscription;
use App\Models\Vendor;
use Carbon\Carbon;

class AdsPackageService
{
    public function getAllWithFeatures($currentPackageName)
    {
        $tiers = [
            'Starter' => 1,
            'Standard' => 2,
            'premium' => 3,
        ];


        //return AdsPackage::with(['features:id,name,type'])->orderBy('id')->get();
        $query = AdsPackage::with(['features:id,name,type'])
            ->orderBy('id');
        if (!empty($currentPackageName)) {

            $currentRank = $tiers[$currentPackageName] ?? null;

            if ($currentRank !== null) {

                $allowed = collect($tiers)
                    ->filter(fn($rank) => $rank >= $currentRank)
                    ->keys()
                    ->toArray();

                $query->whereIn('name', $allowed);
            }
        }
        return $query->get();
    }

    public function calculateAdsUpgradePrice($vendor, $newPackage)
    {
        $active = $vendor->activeAdsSubscription;

        if (!$active) {
            return [
                'adjustment_amount' => 0,
                'amount' => $newPackage->price,
            ];
        }

        $start = Carbon::parse($active->start_date);
        $end = Carbon::parse($active->end_date);
        $now = Carbon::today();

        if ($now->gte($end)) {
            return [
                'adjustment_amount' => 0,
                'amount' => $newPackage->price,
            ];
        }

        $totalDays = $start->diffInDays($end) + 1;
        $usedDays = $start->diffInDays($now) + 1;

        $remainingDays = max($totalDays - $usedDays, 0);

        $dailyPrice = $active->adsPackage->price / $totalDays;

        $remainingAmount = $dailyPrice * $remainingDays;

        $payable = max($newPackage->price - $remainingAmount, 0);

        return [
            'adjustment_amount' => round($remainingAmount, 2),
            'amount' => round($payable, 2),
        ];
    }

    public function getVendorActivePackage()
    {
        return Vendor::with(['activeAdsSubscription', 'activeAdsSubscription.adsPackage', 'activeAdsSubscription.adsPackage.features:id,name,type'])
            ->where('id', auth('vendor')->id())
            ->first();
    }
}
