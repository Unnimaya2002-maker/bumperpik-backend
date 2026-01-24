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
        $data['is_unlimited'] = isset($data['is_unlimited']) ? (int) $data['is_unlimited'] : 0;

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

        if (!empty($mediaFiles)) {
            $oldFiles = PromotionMedia::where('promotion_id', $contest->id)->get();

            foreach ($oldFiles as $old) {
                if (Storage::disk('s3')->exists($old->file_path)) {
                    Storage::disk('s3')->delete($old->file_path);
                }
                $old->delete();
            }

            foreach ($mediaFiles as $file) {
                $type = $file->getClientOriginalExtension() === 'mp4' ? 'video' : 'image';
                $path = Storage::disk('s3')->putFile('offers/media', $file);

                PromotionMedia::create([
                    'promotion_id' => $contest->id,
                    'type' => $type,
                    'file_path' => $path,
                ]);
            }
        }

        return $contest->fresh()->load('media');
    }

    public function softDelete(Promotion $contest, string $reason): void
    {
        $contest->update(['deleted_reason' => $reason]);
        $contest->delete();
    }

    public function withdrawContest(int $contestId): Promotion
    {
        $vendor = auth('vendor')->user();

        // Find the contest and verify vendor owns it
        $contest = Promotion::where('id', $contestId)
            ->where('vendor_id', $vendor->id)
            ->where('type', 'contest')
            ->firstOrFail();

        // Update approval status to 'Withdrawn'
        $contest->update(['approval' => 'Withdrawn']);

        return $contest;
    }
}
