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
        $adsPackages = $this->adsPackageService->getAllWithFeatures();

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
            'data' => VendorAdsPackageResource::collection($activeAdsPackages),
        ]);
    }
}
