<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ScratchCardResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $isExpired = $this->end_date && \Carbon\Carbon::parse($this->end_date)->endOfDay()->isPast();

        $now = \Carbon\Carbon::now();
        $startDate = \Carbon\Carbon::parse($this->start_date);
        $endDate = $this->end_date ? \Carbon\Carbon::parse($this->end_date)->endOfDay() : null;
        $isActive = $startDate->lte($now) && (!$endDate || $endDate->gte($now));

        return [
            'id' => $this->id,
            'vendor_id' => $this->vendor_id,
            'title' => $this->title,
            'description' => $this->description,
            'discount_type' => $this->discount_type,
            'discount' => $this->discount,
            'winner_limit' => $this->winner_limit,
            'minimum_purchase_limit' => $this->minimum_purchase_limit,
            'claim_count' => $this->claim_count,
            'how_it_works_video' => $this->how_it_works_video ? Storage::disk('s3')->url($this->how_it_works_video) : null,
            'terms' => $this->terms,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'approval' => $this->approval,
            'is_favourited' => auth('customer')->check()
                ? $this->favouritedBy()->where('customer_id', auth('customer')->id())->exists()
                : false,
            'expire' => $isExpired,
            'status' => $isActive ? 'active' : 'inactive',
            'media' => $this->media->map(function ($item) {
                return [
                    'id' => $item->id,
                    'type' => $item->type,
                    'url' => Storage::disk('s3')->url($item->file_path),
                ];
            }),
        ];
    }
}
