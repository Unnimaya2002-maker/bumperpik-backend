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
            return $newPackage->price;
        }

        $start = Carbon::parse($active->start_date);
        $end = Carbon::parse($active->end_date);
        $now = Carbon::now();

        if ($now->gte($end)) {
            return $newPackage->price;
        }

        $totalDays = $start->diffInDays($end);
        $usedDays = $start->diffInDays($now);

        $remaining = max($totalDays - $usedDays, 0);

        $dailyPrice = $active->adsPackage->price / $totalDays;

        $remainingAmount = $dailyPrice * $remaining;

        $payable = $newPackage->price - $remainingAmount;

        return [
            'adjustment_amount' => $remainingAmount,
            'amount' => $payable,
        ];
    }

    public function getVendorActivePackage()
    {
        return Vendor::with(['activeAdsSubscription', 'activeAdsSubscription.adsPackage', 'activeAdsSubscription.adsPackage.features:id,name,type'])
            ->where('id', auth('vendor')->id())
            ->first();
    }
}
