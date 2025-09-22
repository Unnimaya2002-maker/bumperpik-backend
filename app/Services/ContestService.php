<?php

namespace App\Services;

use App\Models\Promotion;
use App\Models\PromotionMedia;
use Illuminate\Support\Facades\Storage;

class ContestService
{
    public function getAll()
    {
        return Promotion::with('media')->where('type', 'contest')->where('vendor_id', auth('vendor')->id())->latest()->get();
    }

    public function create(array $data, array $mediaFiles = [])
    {
        $data['start_date'] = \Carbon\Carbon::createFromFormat('d-m-Y', $data['start_date'])->format('Y-m-d');
        $data['end_date'] = isset($data['end_date'])
            ? \Carbon\Carbon::createFromFormat('d-m-Y', $data['end_date'])->format('Y-m-d')
            : null;

        $data['vendor_id'] = auth('vendor')->id();
        $data['type'] = 'contest';

        $contest = Promotion::create($data);

        foreach ($mediaFiles as $file) {
            $type = $file->getClientOriginalExtension() === 'mp4' ? 'video' : 'image';
            $path = Storage::disk('s3')->putFile('contests/media', $file);

            PromotionMedia::create([
                'promotion_id' => $contest->id,
                'type' => $type,
                'file_path' => $path,
            ]);
        }

        return $contest->load('media');
    }

    public function update(Promotion $contest, array $data, array $mediaFiles = [])
    {
        $data['start_date'] = \Carbon\Carbon::createFromFormat('d-m-Y', $data['start_date'])->format('Y-m-d');
        $data['end_date'] = isset($data['end_date'])
            ? \Carbon\Carbon::createFromFormat('d-m-Y', $data['end_date'])->format('Y-m-d')
            : null;

        $contest->update($data);

        foreach ($mediaFiles as $file) {
            $type = $file->getClientOriginalExtension() === 'mp4' ? 'video' : 'image';
            $path = Storage::disk('s3')->putFile('offers/media', $file);

            PromotionMedia::create([
                'promotion_id' => $contest->id,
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

        return $contest->fresh()->load('media');
    }

    public function softDelete(Promotion $contest, string $reason): void
    {
        $contest->update(['deleted_reason' => $reason]);
        $contest->delete();
    }
}