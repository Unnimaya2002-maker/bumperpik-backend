<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\CustomerOfferRequest;
use App\Http\Requests\DeleteOfferMediaRequest;
use App\Http\Requests\DeleteOfferRequest;
use App\Http\Resources\CartOfferResource;
use App\Http\Resources\CategoryResource;
use App\Models\CartPromotion;
use App\Models\Promotion;
use App\Models\User;
use App\Services\CartOfferService;
use App\Services\CategoryService;
use App\Services\SearchService;
use Illuminate\Http\Request;
use App\Services\OfferService;
use App\Http\Controllers\Controller;
use App\Http\Resources\OfferResource;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreOfferRequest;
use App\Notifications\VendorOfferModified;
use App\Helpers\Helper;

class OfferController extends Controller
{
    protected $offerService;
    protected $cartOfferService;
    protected $searchService;
    protected $categoryService;

    public function __construct(OfferService $offerService, CartOfferService $cartOfferService, CategoryService $categoryService, SearchService $searchService)
    {
        $this->offerService = $offerService;
        $this->cartOfferService = $cartOfferService;
        $this->searchService = $searchService;
        $this->categoryService = $categoryService;
    }

    public function index()
    {
        $offers = $this->offerService->getAll();

        return response()->json([
            'code' => 200,
            'message' => 'Offers fetched successfully',
            'data' => OfferResource::collection($offers),
        ]);
    }

    public function store(StoreOfferRequest $request)
    {
        $data = $request->validated();

        $offer = $this->offerService->create($data, $request->file('media') ?? [], $request->file('brand_logo'));

        return response()->json([
            'code' => 201,
            'message' => 'Offer created successfully',
            'data' => new OfferResource($offer),
        ], 201);
    }

    public function show($id)
    {
        $offer = Promotion::with('media')->findOrFail($id);

        return response()->json([
            'code' => 200,
            'message' => 'Offer fetched successfully',
            'data' => new OfferResource($offer),
        ]);
    }

    public function update(StoreOfferRequest $request, $id)
    {
        $offer = Promotion::with('media')->findOrFail($id);

        $data = $request->validated();

        $offer = $this->offerService->update($offer, $data, $request->file('media') ?? [], $request->file('brand_logo'), $data['delete_media_ids'] ?? []);

        User::role('admin')->get()->each(function ($admin) use ($offer) {
            $admin->notify(new VendorOfferModified($offer, 'edited'));
        });

        return response()->json([
            'code' => 200,
            'message' => 'Offer updated successfully',
            'data' => new OfferResource($offer),
        ]);
    }

    public function destroy(DeleteOfferRequest $request, $id)
    {
        $offer = Promotion::with('media')->findOrFail($id);

        $this->offerService->softDelete($offer, $request->validated()['deleted_reason']);

        // Notify admins
        User::role('admin')->get()->each(function ($admin) use ($offer) {
            $admin->notify(new VendorOfferModified($offer, 'deleted'));
        });

        return response()->json([
            'code' => 200,
            'message' => 'Offer soft-deleted successfully with reason.',
        ]);
    }

    /*public function customeroffers(CustomerOfferRequest $request)
    {
        $customer = auth()->user();
        $customerLat = $customer->latitude;
        $customerLng = $customer->longitude;

        $cartOfferIds = CartPromotion::where('customer_id', $customer->id)
            ->pluck('promotion_id')
            ->toArray();

        $validated = $request->validated();
        $categoryId = $validated['category_id'] ?? null;
        $subCategoryId = $validated['sub_category_id'] ?? null;
        $sortBy = $validated['sort_by'] ?? null;
        $distanceFilter = $validated['distance_filter'] ?? null;
        $search = $validated['search'] ?? null;

        $offersQuery = Promotion::with(['media', 'vendor'])
            ->where('type', 'offer')
            ->whereNotIn('id', $cartOfferIds)
            ->where('approval', 'Accepted')
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now());

        if (!empty($categoryId)) {
            $offersQuery->whereHas('vendor', function ($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
            });
        }

        if (!empty($subCategoryId)) {
            $offersQuery->where('sub_category_id', $subCategoryId);
        }

        if (!empty($sortBy) && in_array($sortBy, [1, 2])) {
            $offersQuery->latest();
        }

        $offers = $offersQuery->get();

        // Add distance
        $offers->each(function ($offer) use ($customerLat, $customerLng) {
            $vendor = $offer->vendor;
            $offer->distance = Helper::geo_distance(
                $customerLat,
                $customerLng,
                $vendor->latitude ?? 0,
                $vendor->longitude ?? 0
            );
        });

        // Apply Distance Filter
        if ($distanceFilter) {
            $offers = $offers->filter(function ($offer) use ($distanceFilter) {
                return $offer->distance <= (int)$distanceFilter;
            })->values();
        }

        // Sort
        if ($sortBy == 2) {
            $offers = $offers->sortBy('distance')->values();
        } elseif ($sortBy == 3) {
            $offers = $offers->sortByDesc('distance')->values();
        }

        $categories = $this->categoryService->getAll();

        if (!empty($search)) {
            $offersQuery->where(function ($query) use ($search) {
                $query->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%")
                    ->orWhereHas('vendor', function ($q) use ($search) {
                        $q->where('establishment_name', 'LIKE', "%{$search}%")
                            ->orWhere('brand_name', 'LIKE', "%{$search}%");
                    });
            });

            $this->searchService->create($request->validated());
        }

        return response()->json([
            'code' => 200,
            'message' => 'Data fetched successfully',
            'offers' => OfferResource::collection($offers),
            'categories' => CategoryResource::collection($categories),
        ]);
    }*/

    public function customeroffers(CustomerOfferRequest $request)
    {
        $customer = auth()->user();
        $customerLat = $customer->latitude;
        $customerLng = $customer->longitude;

        $cartOfferIds = CartPromotion::where('customer_id', $customer->id)
            ->pluck('promotion_id')
            ->toArray();

        $validated = $request->validated();
        $categoryId = $validated['category_id'] ?? null;
        $subCategoryId = $validated['sub_category_id'] ?? null;
        $sortBy = $validated['sort_by'] ?? null;
        $distanceFilter = $validated['distance_filter'] ?? null;
        $search = $validated['search'] ?? null;

        $offersQuery = Promotion::with(['media', 'vendor'])
            ->where('type', 'offer')
            ->whereNotIn('id', $cartOfferIds)
            ->where('approval', 'Accepted')
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now());

        if (!empty($categoryId)) {
            $offersQuery->whereHas('vendor', function ($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
            });
        }

        if (!empty($subCategoryId)) {
            $offersQuery->where('sub_category_id', $subCategoryId);
        }

        if (!empty($sortBy) && in_array($sortBy, [1, 2])) {
            $offersQuery->latest();
        }

        // Handle search before fetching offers
        if (!empty($search)) {
            $offersQuery->where(function ($query) use ($search) {
                $query->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%")
                    ->orWhereHas('vendor', function ($q) use ($search) {
                        $q->where('establishment_name', 'LIKE', "%{$search}%")
                            ->orWhere('brand_name', 'LIKE', "%{$search}%");
                    });
            });

            $this->searchService->create($request->validated());
        }

        $offers = $offersQuery->get();

        // Add distance
        $offers->each(function ($offer) use ($customerLat, $customerLng) {
            $vendor = $offer->vendor;
            $offer->distance = Helper::geo_distance(
                $customerLat,
                $customerLng,
                $vendor->latitude ?? 0,
                $vendor->longitude ?? 0
            );
        });

        // Apply Distance Filter
        if ($distanceFilter) {
            $offers = $offers->filter(function ($offer) use ($distanceFilter) {
                return $offer->distance <= (int)$distanceFilter;
            })->values();
        }

        // Sort
        if ($sortBy == 2) {
            $offers = $offers->sortBy('distance')->values();
        } elseif ($sortBy == 3) {
            $offers = $offers->sortByDesc('distance')->values();
        }

        // Fetch up to 5 active ads
        $ads = \App\Models\VendrAds::whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->limit(5)
            ->get();

        // Prepare offers and ads for interleaving
        $offersArray = $offers->values()->all();
        $adsArray = $ads->values()->all();
        $finalList = [];
        $adsIndex = 0;
        $offersCount = count($offersArray);

        for ($i = 0; $i < $offersCount; $i++) {
            // Add offer with is_ads = false
            $offer = $offersArray[$i];
            $offerResource = (new \App\Http\Resources\OfferResource($offer))->toArray(request());
            $offerResource['is_ads'] = false;
            $finalList[] = $offerResource;

            // After every 3 offers, insert an ad if available
            if ((($i + 1) % 3 == 0) && isset($adsArray[$adsIndex])) {
                $ad = $adsArray[$adsIndex];
                $adResource = [
                    'id' => $ad->id,
                    'banner_image' => $ad->banner_image,
                    'start_date' => $ad->start_date,
                    'end_date' => $ad->end_date,
                    'is_ads' => true,
                ];
                $finalList[] = $adResource;
                $adsIndex++;

                // If 5 ads are shown, stop inserting ads
                if ($adsIndex >= 5) {
                    break;
                }
            }
        }

        // If there are remaining offers after last ad, add them
        if ($adsIndex >= 5 && $i < $offersCount - 1) {
            for ($j = $i + 1; $j < $offersCount; $j++) {
                $offer = $offersArray[$j];
                $offerResource = (new \App\Http\Resources\OfferResource($offer))->toArray(request());
                $offerResource['is_ads'] = false;
                $finalList[] = $offerResource;
            }
        }

        $categories = $this->categoryService->getAll();

        return response()->json([
            'code' => 200,
            'message' => 'Data fetched successfully',
            'offers' => $finalList,
            'categories' => CategoryResource::collection($categories),
        ]);
    }

    public function history($id)
    {
        $avail_offers = $this->cartOfferService->getAllRedeemOffers($id);

        return response()->json([
            'code' => 200,
            'message' => 'Data fetched successfully!',
            'data' => CartOfferResource::collection($avail_offers),
        ], 200);
    }

    public function customerHistory()
    {
        $avail_offers = $this->cartOfferService->getAllRedeemOffers(null, auth('customer')->id());

        return response()->json([
            'code' => 200,
            'message' => 'Data fetched successfully!',
            'data' => CartOfferResource::collection($avail_offers),
        ], 200);
    }
}
