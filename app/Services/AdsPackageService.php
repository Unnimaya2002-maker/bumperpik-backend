<?php

namespace App\Services;

use App\Models\AdsPackage;

class AdsPackageService
{
    public function getAllWithFeatures()
    {
        return AdsPackage::with(['features:id,name,type'])->orderBy('id')->get();
    }
}