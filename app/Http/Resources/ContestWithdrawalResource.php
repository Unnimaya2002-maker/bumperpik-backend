<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContestWithdrawalResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type,
            'vendor_id' => $this->vendor_id,
            'approval' => $this->approval,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'winner_limit' => $this->winner_limit,
            'no_of_participants' => $this->no_of_participants,
            'claim_count' => $this->claim_count,
            'quantity' => $this->quantity,
            'is_unlimited' => $this->is_unlimited,
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}
