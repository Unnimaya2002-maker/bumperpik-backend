<?php

namespace App\Services;

use App\Models\AdsPackage;
use App\Models\SubscribeAdsSubscription;
use App\Models\Vendor;

class AdsPackageService
{
    public function getAllWithFeatures()
    {
        return AdsPackage::with(['features:id,name,type'])->orderBy('id')->get();
    }

    public function getVendorActivePackage()
    {
        return Vendor::with(['activeAdsSubscription', 'activeAdsSubscription.adsPackage', 'activeAdsSubscription.adsPackage.features:id,name,type'])
            ->where('id', auth('vendor')->id())
            ->first();
    }
}