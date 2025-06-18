<?php

namespace App\Services;

use App\Models\Promotion;
use App\Models\PromotionMedia;
use Illuminate\Support\Facades\Storage;

class ScratchCardService
{
    public function getAll()
    {
        return Promotion::with('media')->where('type', 'scratch card')->where('vendor_id', auth('vendor')->id())->latest()->get();
    }

    public function create(array $data, array $mediaFiles = [], $video = null)
    {
        if ($video) {
            $data['how_it_works_video'] = Storage::disk('s3')->putFile('scratch_cards/brand_logos', $video, 'public');
        }

        $data['start_date'] = \Carbon\Carbon::createFromFormat('d-m-Y', $data['start_date'])->format('Y-m-d');
        $data['end_date'] = isset($data['end_date'])
            ? \Carbon\Carbon::createFromFormat('d-m-Y', $data['end_date'])->format('Y-m-d')
            : null;

        $data['type'] = 'scratch card';

        $scratch_card = Promotion::create($data);

        foreach ($mediaFiles as $file) {
            $type = $file->getClientOriginalExtension() === 'mp4' ? 'video' : 'image';
            $path = Storage::disk('s3')->putFile('offers/media', $file, 'public');

            PromotionMedia::create([
                'promotion_id' => $scratch_card->id,
                'type' => $type,
                'file_path' => $path,
            ]);
        }

        return $scratch_card->load('media');
    }

    public function update(Promotion $scratch_card, array $data, array $mediaFiles = [], $video = null)
    {
        if ($video) {
            if ($scratch_card->how_it_works_video && Storage::disk('s3')->exists($scratch_card->how_it_works_video)) {
                Storage::disk('s3')->delete($scratch_card->how_it_works_video);
            }

            $data['how_it_works_video'] = Storage::disk('s3')->putFile('offers/brand_logos', $video, 'public');
        }

        $data['start_date'] = \Carbon\Carbon::createFromFormat('d-m-Y', $data['start_date'])->format('Y-m-d');
        $data['end_date'] = isset($data['end_date'])
            ? \Carbon\Carbon::createFromFormat('d-m-Y', $data['end_date'])->format('Y-m-d')
            : null;

        $scratch_card->update($data);

        foreach ($mediaFiles as $file) {
            $type = $file->getClientOriginalExtension() === 'mp4' ? 'video' : 'image';
            $path = Storage::disk('s3')->putFile('offers/media', $file, 'public');

            PromotionMedia::create([
                'promotion_id' => $scratch_card->id,
                'type' => $type,
                'file_path' => $path,
            ]);
        }

        // if (!empty($deleteMediaIds)) {
        //     $mediaItems = PromotionMedia::whereIn('id', $deleteMediaIds)->get();

        //     foreach ($mediaItems as $media) {
        //         if (Storage::disk('s3')->exists($media->file_path)) {
        //             Storage::disk('s3')->delete($media->file_path);
        //         }
        //         $media->delete();
        //     }
        // }

        return $scratch_card->fresh()->load('media');
    }
}