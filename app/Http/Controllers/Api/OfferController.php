<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\CustomerOfferRequest;
use App\Http\Requests\DeleteOfferMediaRequest;
use App\Http\Requests\DeleteOfferRequest;
use App\Http\Requests\UpdateOfferRequest;
use App\Http\Resources\CartOfferResource;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\OfferDetailsResource;
use App\Http\Resources\VendorProfileResource;
use App\Models\CartPromotion;
use App\Models\Category;
use App\Models\Promotion;
use App\Models\User;
use App\Models\VendrAd;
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
use App\Models\Banner;
use App\Http\Resources\BannerResource;
use DB;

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
        // Helper::sendMasterNotification($offer->vendor, 'offer_added', ['id' => $offer->id, 'type' => 'offer_added']);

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
            'data' => new OfferDetailsResource($offer),
        ]);
    }

    public function details($id)
    {
        $offer = Promotion::with('media', 'vendor')->findOrFail($id);

        if ($offer->vendor_id !== auth('vendor')->id()) {
            return response()->json([
                'code' => 403,
                'message' => 'You are not authorized to view this offer.'
            ], 403);
        }

        return response()->json([
            'code' => 200,
            'message' => 'Offer fetched successfully',
            'data' => [
                'offer' => new OfferDetailsResource($offer),
                'vendor' => new VendorProfileResource($offer->vendor)
            ],
        ]);
    }

    public function update(UpdateOfferRequest $request, $id)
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
            'message' => 'Offer deleted successfully with reason.',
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
        DB::enableQueryLog();

        $cartOfferIds = CartPromotion::where('customer_id', $customer->id)
            ->pluck('promotion_id')
            ->filter()
            ->toArray();

        $validated = $request->validated();
        $categoryIds = $validated['category_id'] ?? [];
        if (!is_array($categoryIds)) {
            $categoryIds = [$categoryIds];
        }

        $subCategoryId = $validated['sub_category_id'] ?? null;
        $sortBy = $validated['sort_by'] ?? null;
        $distanceFilter = $validated['distance_filter'] ?? null;
        $search = $validated['search'] ?? null;

        $customerLat = $customer->latitude;
        $customerLng = $customer->longitude;

        $offersQuery = Promotion::with(['media', 'vendor'])
            ->where('type', 'offer')
            ->whereNotIn('id', $cartOfferIds)
            ->where('approval', 'Accepted')
            ->whereDate('start_date', '<=', now())
            ->where(function ($query) {
                $query->whereDate('end_date', '>=', now())
                    ->orWhereNull('end_date');
            })->where(function ($query) {
                $query->where('is_unlimited', 1)
                    ->orWhere('quantity', '>', 0);
            });

        if (!empty($categoryIds)) {
            $offersQuery->whereHas('subCategory', function ($q) use ($categoryIds) {
                $q->whereIn('parent_id', $categoryIds);
            });
        }

        if (!empty($subCategoryId)) {
            $offersQuery->where('sub_category_id', $subCategoryId);
        }

        if (!empty($sortBy) && in_array($sortBy, [1, 2, 3, 4])) {
            // sortBy 1 = Latest (default), 2/3/4 need distance calculation so sort after
            if ($sortBy == 1) {
                $offersQuery->latest();
            } else {
                $offersQuery->latest(); // will be overridden after distance calculation
            }
        } else {
            $offersQuery->latest();
        }

        if (!empty($search)) {
            $offersQuery->where(function ($query) use ($search) {
                $query->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%")
                    ->orWhereHas('vendor', function ($q) use ($search) {
                        $q->where('establishment_name', 'LIKE', "%{$search}%")
                            ->orWhere('brand_name', 'LIKE', "%{$search}%");
                    });
            });

            $this->searchService->create($search);
        }

        $offers = $offersQuery->get();

        $offers->each(function ($offer) use ($customerLat, $customerLng) {
            $vendor = $offer->vendor;
            $offer->distance = Helper::geo_distance(
                $customerLat,
                $customerLng,
                $vendor->latitude ?? 0,
                $vendor->longitude ?? 0,
                'K'
            );
        });

        if ($distanceFilter) {
            $offers = $offers->filter(function ($offer) use ($distanceFilter) {
                return $offer->distance <= (int) $distanceFilter;
            })->values();
        }

        if ($sortBy == 1) {
            // Latest (default) - already sorted by query, keep as is
            $offers = $offers->values();
        } elseif ($sortBy == 2) {
            $offers = $offers->sortBy('distance')->values();
        } elseif ($sortBy == 3) {
            $offers = $offers->sortByDesc('distance')->values();
        } elseif ($sortBy == 4) {
            $offers = $offers->sortByDesc('average_rating')->values();
        } else {
            // No sort_by provided, default to latest
            $offers = $offers->values();
        }

        $ads = VendrAd::whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->where('is_blocked', 0)
            ->where('approval', 'Accepted')
            ->latest()
            ->get();

        $offersArray = $offers->values()->all();
        $adsArray = $ads->values()->all();

        $finalList = [];
        $adsIndex = 0;
        $offersIndex = 0;
        $offersCount = count($offersArray);
        $adsCount = count($adsArray);

        while ($offersIndex < $offersCount || $adsIndex < $adsCount) {
            for ($i = 0; $i < 3 && $offersIndex < $offersCount; $i++, $offersIndex++) {
                $offer = $offersArray[$offersIndex];
                $offerResource = (new OfferResource($offer))->toArray(request());
                $offerResource['is_ads'] = false;
                $finalList[] = $offerResource;
            }

            $adsMedia = [];
            for ($i = 0; $i < 5 && $adsIndex < $adsCount; $i++, $adsIndex++) {
                $ad = $adsArray[$adsIndex];
                $adsMedia[] = [
                    'id' => $ad->id,
                    'type' => 'ads',
                    'url' => $ad->banner_image ? Storage::disk('s3')->url($ad->banner_image) : null,
                    'start_date' => $ad->start_date,
                    'end_date' => $ad->end_date,
                    'is_ads' => true,
                ];
            }

            if (!empty($adsMedia)) {
                $finalList[] = [
                    'media' => $adsMedia,
                    'is_ads' => true,
                ];
            }

            if (($offersIndex >= $offersCount) && empty($adsMedia)) {
                break;
            }
        }

        $categories = $this->categoryService->getAll();
        $banners = Banner::where('status', 1)->get();

        return response()->json([
            'code' => 200,
            'message' => 'Data fetched successfully',
            'offers' => $finalList,
            'categories' => CategoryResource::collection($categories),
            'banners' => BannerResource::collection($banners),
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
