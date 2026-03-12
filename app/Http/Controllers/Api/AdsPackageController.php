<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AdsPackageResource;
use App\Http\Resources\VendorAdsPackageResource;
use App\Services\AdsPackageService;
use Illuminate\Http\Request;

class AdsPackageController extends Controller
{
    protected $adsPackageService;

    public function __construct(AdsPackageService $adsPackageService)
    {
        $this->adsPackageService = $adsPackageService;
    }

    public function index()
    {
        $vendor = auth('vendor')->user();

        $currentPackageId = null;
        $currentPackageName = null;

        if ($vendor && $vendor->activeAdsSubscription && $vendor->activeAdsSubscription->adsPackage) {

            $currentPackageId = $vendor->activeAdsSubscription->adsPackage->id;
            $currentPackageName = $vendor->activeAdsSubscription->adsPackage->name;
        }

        $adsPackages = $this->adsPackageService
            ->getAllWithFeatures($currentPackageName);


        // Priority
        $tiers = [
            'Starter' => 1,
            'Standard' => 2,
            'Premium' => 3,
        ];

        $currentRank = $tiers[$currentPackageName] ?? null;
        if ($currentRank !== null) {
            $adsPackages = $adsPackages->filter(function ($pkg) use ($tiers, $currentRank) {
                $pkgRank = $tiers[$pkg->name] ?? null;
                return $pkgRank >= $currentRank;
            })->values();
        }
        dd($currentPackageName, $currentRank, $adsPackages->pluck('name'));

        $adsPackages->each(function ($pkg) use ($currentPackageId, $tiers, $currentRank, $vendor) {
            $pkg->is_subscribed = $pkg->id == $currentPackageId;

            if ($currentRank !== null) {

                $pkgRank = $tiers[$pkg->name] ?? null;

                // Upgrade flag
                $pkg->is_upgrade = $pkgRank > $currentRank;

                // Prorated price
                if ($pkg->is_upgrade) {

                    $pkg->payable_price =
                        $this->adsPackageService
                            ->calculateAdsUpgradePrice($vendor, $pkg);

                } else {

                    $pkg->payable_price = null;
                }

            } else {

                // First time user
                $pkg->is_upgrade = false;
                $pkg->payable_price = $pkg->price;
            }
        });

        return response()->json([
            'code' => 200,
            'message' => 'Ads packages fetched successfully!',
            'data' => AdsPackageResource::collection($adsPackages),
        ]);
    }

    public function active()
    {
        $activeAdsPackages = $this->adsPackageService->getVendorActivePackage();

        return response()->json([
            'code' => 200,
            'message' => 'Vendor Active Ads packages fetched successfully!',
            'data' => new VendorAdsPackageResource($activeAdsPackages),
        ]);
    }
}
