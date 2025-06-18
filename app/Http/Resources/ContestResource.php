<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ContestResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $isExpired = $this->end_date && \Carbon\Carbon::parse($this->end_date)->isPast();

        $now = \Carbon\Carbon::now();
        $startDate = \Carbon\Carbon::parse($this->start_date);
        $endDate = $this->end_date ? \Carbon\Carbon::parse($this->end_date) : null;
        $isActive = $startDate->lte($now) && (!$endDate || $endDate->gte($now));

        return [
            'id' => $this->id,
            'vendor_id' => $this->vendor_id,
            'title' => $this->title,
            'description' => $this->description,
            'no_of_participants' => $this->no_of_participants,
            'winner_price_1st' => $this->winner_price_1st,
            'winner_price_2nd' => $this->winner_price_2nd,
            'winner_price_3rd' => $this->winner_price_3rd,
            'select_winner' => $this->select_winner,
            'terms' => $this->terms,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'approval' => $this->approval,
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
