<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\DeleteOfferMediaRequest;
use App\Http\Requests\DeleteOfferRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Offer;
use App\Models\User;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use App\Services\OfferService;
use App\Http\Controllers\Controller;
use App\Http\Resources\OfferResource;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreOfferRequest;
use App\Notifications\VendorOfferModified;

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
        $offer = Offer::with('media')->findOrFail($id);

        return response()->json([
            'code' => 200,
            'message' => 'Offer fetched successfully',
            'data' => new OfferResource($offer),
        ]);
    }

    public function update(StoreOfferRequest $request, $id)
    {
        $offer = Offer::with('media')->findOrFail($id);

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
        $offer = Offer::with('media')->findOrFail($id);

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

    public function customeroffers(){

        $customerId = auth()->id(); // Or pass customer ID as a parameter
         // Get offer IDs already in the customer's cart
        $cartOfferIds = \DB::table('cart_offers')
            ->where('customer_id', $customerId)
            ->pluck('offer_id')
            ->toArray();

        // Get offers not in cart and within valid date range
        $offers =  Offer::with('media')
            ->whereNotIn('id', $cartOfferIds)
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->latest()
            ->get();

        $categories = $this->categoryService->getAll();

        return response()->json([
            'code' => 200,
            'message' => 'Data fetched successfully',
            'offers' => OfferResource::collection($offers),
            'categories' => CategoryResource::collection($categories),
        ]);
    }

}
