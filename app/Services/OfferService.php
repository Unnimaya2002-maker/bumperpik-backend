<?php

namespace App\Services;

use App\Models\Promotion;
use App\Models\PromotionMedia;
use Illuminate\Support\Facades\Storage;

class OfferService
{
    public function getAll()
    {
        return Promotion::with('media')->where('type', 'offer')->where('vendor_id', auth('vendor')->id())->latest()->get();
    }

    public function create(array $data, array $mediaFiles = [], $brandLogo = null)
    {
        if ($brandLogo) {
            $data['brand_logo'] = Storage::disk('s3')->putFile('offers/brand_logos', $brandLogo);
        }

        $data['start_date'] = \Carbon\Carbon::createFromFormat('d-m-Y', $data['start_date'])->format('Y-m-d');
        $data['end_date'] = isset($data['end_date'])
            ? \Carbon\Carbon::createFromFormat('d-m-Y', $data['end_date'])->format('Y-m-d')
            : null;

        $data['type'] = 'offer';
        $data['template'] = $data['offer_template'];
        $data['approval'] = 'Accepted';
        $data['is_unlimited'] = isset($data['is_unlimited']) ? (int) $data['is_unlimited'] : 0;

        $offer = Promotion::create($data);

        foreach ($mediaFiles as $file) {
            $type = $file->getClientOriginalExtension() === 'mp4' ? 'video' : 'image';
            $path = Storage::disk('s3')->putFile('offers/media', $file);

            PromotionMedia::create([
                'promotion_id' => $offer->id,
                'type' => $type,
                'file_path' => $path,
            ]);
        }

        return $offer->load('media');
    }

    public function update(Promotion $offer, array $data, array $mediaFiles = [], $brandLogo = null, array $deleteMediaIds = [])
    {
        if ($brandLogo) {
            if ($offer->brand_logo && Storage::disk('s3')->exists($offer->brand_logo)) {
                Storage::disk('s3')->delete($offer->brand_logo);
            }

            $data['brand_logo'] = Storage::disk('s3')->putFile('offers/brand_logos', $brandLogo);
        }

        $data['start_date'] = \Carbon\Carbon::createFromFormat('d-m-Y', $data['start_date'])->format('Y-m-d');
        $data['end_date'] = isset($data['end_date'])
            ? \Carbon\Carbon::createFromFormat('d-m-Y', $data['end_date'])->format('Y-m-d')
            : null;

        $data['template'] = $data['offer_template'];

        $offer->update($data);

        foreach ($mediaFiles as $file) {
            $type = $file->getClientOriginalExtension() === 'mp4' ? 'video' : 'image';
            $path = Storage::disk('s3')->putFile('offers/media', $file);

            PromotionMedia::create([
                'promotion_id' => $offer->id,
                'type' => $type,
                'file_path' => $path,
            ]);
        }

        if (!empty($deleteMediaIds)) {
            $mediaItems = PromotionMedia::whereIn('id', $deleteMediaIds)->get();

            foreach ($mediaItems as $media) {
                if (Storage::disk('s3')->exists($media->file_path)) {
                    Storage::disk('s3')->delete($media->file_path);
                }
                $media->delete();
            }
        }

        return $offer->fresh()->load('media');
    }

    public function deleteMultipleMedia(array $mediaIds): void
    {
        $mediaItems = PromotionMedia::whereIn('id', $mediaIds)->get();

        foreach ($mediaItems as $media) {
            if (Storage::disk('s3')->exists($media->file_path)) {
                Storage::disk('s3')->delete($media->file_path);
            }
            $media->delete();
        }
    }

    public function softDelete(Promotion $offer, string $reason): void
    {
        $offer->update(['deleted_reason' => $reason]);
        $offer->delete();
    }

    public function customerOffers()
    {
        return Promotion::with('media')->latest()->get();
    }
}