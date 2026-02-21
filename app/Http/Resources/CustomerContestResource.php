<?php

namespace App\Http\Resources;

use App\Models\PromotionRegistration;
use App\Models\PromotionSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerContestResource extends JsonResource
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
        $registered = PromotionRegistration::where('customer_id', auth('customer')->id())->where('promotion_id', $this->id)->exists();
        $participated = PromotionSubmission::where('customer_id', auth('customer')->id())->where('promotion_id', $this->id)->exists();
        $hasWinnerOrPosition = $this->registrations
            ->contains(fn($r) => (int)$r->winner === 1 && !empty($r->position));

        return [
            'id' => $this->id,
            'vendor_id' => $this->vendor_id,
            'title' => $this->title,
            'description' => $this->description,
            'no_of_participants' => $this->no_of_participants,
            'is_unlimited' => $this->is_unlimited,
            'terms' => $this->terms,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'approval' => $this->approval,
            'expire' => $isExpired,
            'is_required_file' => $this->is_required_file,
            'status' => $isActive ? 'active' : 'inactive',
            'is_registered' => $registered ? 1 : 0,
            'is_participated' => $participated ? 1 : 0,
            'is_winner_announced' => $hasWinnerOrPosition ? 1 : 0,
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
