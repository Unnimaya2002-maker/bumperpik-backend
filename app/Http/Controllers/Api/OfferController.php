<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\DeleteOfferMediaRequest;
use App\Models\Offer;
use App\Models\User;
use Illuminate\Http\Request;
use App\Services\OfferService;
use App\Http\Controllers\Controller;
use App\Http\Resources\OfferResource;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreOfferRequest;
use App\Notifications\VendorOfferModified;

class OfferController extends Controller
{
    protected $service;

    public function __construct(OfferService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $offers = $this->service->getAll();

        return response()->json([
            'code' => 200,
            'message' => 'Offers fetched successfully',
            'data' => OfferResource::collection($offers),
        ]);
    }

    public function store(StoreOfferRequest $request)
    {
        $data = $request->validated();

        $offer = $this->service->create($data, $request->file('media') ?? [], $request->file('brand_logo'));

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

        $offer = $this->service->update($offer, $data, $request->file('media') ?? [], $request->file('brand_logo'), $data['delete_media_ids'] ?? []);

        User::role('admin')->get()->each(function ($admin) use ($offer) {
            $admin->notify(new VendorOfferModified($offer, 'edited'));
        });

        return response()->json([
            'code' => 200,
            'message' => 'Offer updated successfully',
            'data' => new OfferResource($offer),
        ]);
    }

    public function destroy($id)
    {
        $offer = Offer::with('media')->findOrFail($id);

        // Delete brand logo from S3
        if ($offer->brand_logo && Storage::disk('s3')->exists($offer->brand_logo)) {
            Storage::disk('s3')->delete($offer->brand_logo);
        }

        // Delete media files from S3
        foreach ($offer->media as $media) {
            if (Storage::disk('s3')->exists($media->file_path)) {
                Storage::disk('s3')->delete($media->file_path);
            }
        }

        User::role('admin')->get()->each(function ($admin) use ($offer) {
            $admin->notify(new VendorOfferModified($offer, 'deleted'));
        });

        $offer->delete();

        return response()->json([
            'code' => 200,
            'message' => 'Offer deleted successfully',
        ]);
    }

    public function deleteMultipleMedia(DeleteOfferMediaRequest $request)
    {
        $this->service->deleteMultipleMedia($request->validated()['media_ids']);

        return response()->json([
            'code' => 200,
            'message' => 'Selected media files deleted successfully.',
        ]);
    }
}
