<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VendrAds;
use App\Models\User;
use App\Models\Category;
use App\Models\Location;
use App\Models\SubscribeAdsSubscriptions;
use App\Http\Requests\VendorAdsRequest;
use App\Http\Resources\VendorAdsResource;
use App\Services\VendorAdsService;

class AdsController extends Controller
{

    protected $vendorAdsService;

    public function __construct(VendorAdsService $vendorAdsService)
    {
        $this->vendorAdsService = $vendorAdsService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ads = $this->vendorAdsService->getAll();
        return response()->json([
            'code' => 200,
            'message' => 'Ads list fetched successfully!',
            'data' => VendorAdsResource::collection($ads),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(VendorAdsRequest $request)
    {
        $vendorAds = $this->vendorAdsService->create($request->validated(), $request->file('banner_image'));

        return response()->json([
            'code' => 201,
            'message' => 'Ads created successfully!',
            'data' => new VendorAdsResource($vendorAds),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $vendorAd = $this->vendorAdsService->find($id);

        if (!$vendorAd) {
            return response()->json([
                'code' => 404,
                'message' => 'Ad not found!',
            ], 404);
        }

        return response()->json([
            'code' => 200,
            'message' => 'Ad fetched successfully!',
            'data' => new VendorAdsResource($vendorAd),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $vendorAd = $this->vendorAdsService->find($id);

        if (!$vendorAd) {
            return response()->json([
                'code' => 404,
                'message' => 'Ad not found!',
            ], 404);
        }

        return response()->json([
            'code' => 200,
            'message' => 'Ad fetched for editing!',
            'data' => new VendorAdsResource($vendorAd),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $vendorAd = $this->vendorAdsService->update($id, $request->all(), $request->file('banner_image'));

        if (!$vendorAd) {
            return response()->json([
                'code' => 404,
                'message' => 'Ad not found or update failed!',
            ], 404);
        }

        return response()->json([
            'code' => 200,
            'message' => 'Ad updated successfully!',
            'data' => new VendorAdsResource($vendorAd),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $deleted = $this->vendorAdsService->delete($id);

        if (!$deleted) {
            return response()->json([
                'code' => 404,
                'message' => 'Ad not found or delete failed!',
            ], 404);
        }

        return response()->json([
            'code' => 200,
            'message' => 'Ad deleted successfully!',
        ]);
    }
}
