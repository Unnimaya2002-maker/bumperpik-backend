<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\CustomerOfferRequest;
use App\Http\Requests\DeleteOfferMediaRequest;
use App\Http\Requests\DeleteOfferRequest;
use App\Http\Resources\CategoryResource;
use App\Models\CartPromotion;
use App\Models\Promotion;
use App\Models\User;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use App\Services\OfferService;
use App\Http\Controllers\Controller;
use App\Http\Resources\OfferResource;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreOfferRequest;
use App\Notifications\VendorOfferModified;
use DB;

class OfferController extends Controller
{
    protected $offerService;
    protected $categoryService;

    public function __construct(OfferService $offerService, CategoryService $categoryService)
    {
        $this->offerService = $offerService;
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

    public function customeroffers(CustomerOfferRequest $request)
    {
        $customerId = auth()->id();
        DB::enableQueryLog();
        $cartOfferIds = CartPromotion::where('customer_id', $customerId)
            ->pluck('promotion_id')
            ->toArray();

        // Single category ID from request
        $validated = $request->validated();
        $categoryId = $validated['category_id'] ?? null;
        $subCategoryId = $validated['sub_category_id'] ?? null;

        // Build base query
        $offersQuery = Promotion::with(['media', 'vendor'])
            ->where('type', 'offer')
            ->whereNotIn('id', $cartOfferIds)
            ->where('approval', '==', 'Accepted')
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now());

        // Apply category filter via vendor relationship
        if (!empty($categoryId)) {
            $offersQuery->whereHas('vendor', callback: function ($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
            });
        }

        // Apply Sub-Category filter
        if (!empty($subCategoryId)) {
            $offersQuery->where('sub_category_id', $subCategoryId);
        }

        $offers = $offersQuery->latest()->get();
        dd(DB::getQueryLog());
        $categories = $this->categoryService->getAll();

        return response()->json([
            'code' => 200,
            'message' => 'Data fetched successfully',
            'offers' => OfferResource::collection($offers),
            'categories' => CategoryResource::collection($categories),
        ]);
    }
}
