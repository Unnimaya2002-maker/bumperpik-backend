<?php

namespace App\Services;

use App\Models\Offer;
use App\Models\OfferMedia;
use Illuminate\Support\Facades\Storage;

class OfferService
{
    public function create(array $data, array $mediaFiles = [], $brandLogo = null): Offer
    {
        if ($brandLogo) {
            $data['brand_logo'] = Storage::disk('s3')->putFile('offers/brand_logos', $brandLogo, 'public');
        }

        $data['start_date'] = \Carbon\Carbon::createFromFormat('d-m-Y', $data['start_date'])->format('Y-m-d');
        $data['end_date'] = isset($data['end_date'])
            ? \Carbon\Carbon::createFromFormat('d-m-Y', $data['end_date'])->format('Y-m-d')
            : null;

        $offer = Offer::create($data);

        foreach ($mediaFiles as $file) {
            $type = $file->getClientOriginalExtension() === 'mp4' ? 'video' : 'image';
            $path = Storage::disk('s3')->putFile('offers/media', $file, 'public');

            OfferMedia::create([
                'offer_id' => $offer->id,
                'type' => $type,
                'file_path' => $path,
            ]);
        }

        return $offer->load('media');
    }

    public function update(Offer $offer, array $data, array $mediaFiles = [], $brandLogo = null): Offer
    {
        if ($brandLogo) {
            if ($offer->brand_logo && Storage::disk('s3')->exists($offer->brand_logo)) {
                Storage::disk('s3')->delete($offer->brand_logo);
            }

            $data['brand_logo'] = Storage::disk('s3')->putFile('offers/brand_logos', $brandLogo, 'public');
        }

        $data['start_date'] = \Carbon\Carbon::createFromFormat('d-m-Y', $data['start_date'])->format('Y-m-d');
        $data['end_date'] = isset($data['end_date'])
            ? \Carbon\Carbon::createFromFormat('d-m-Y', $data['end_date'])->format('Y-m-d')
            : null;

        $offer->update($data);

        foreach ($mediaFiles as $file) {
            $type = $file->getClientOriginalExtension() === 'mp4' ? 'video' : 'image';
            $path = Storage::disk('s3')->putFile('offers/media', $file, 'public');

            OfferMedia::create([
                'offer_id' => $offer->id,
                'type' => $type,
                'file_path' => $path,
            ]);
        }

        return $offer->fresh()->load('media');
    }
}