<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportResource extends JsonResource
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
            'customer_id' => $this->customer_id,
            'reason' => $this->reason,
            'details' => $this->details,
            'reply' => $this->reply,
            'reportable' => $this->whenLoaded('reportable', function () {

                if (!$this->reportable) {
                    return null;
                }

                return match ($this->reportable_type) {

                    \App\Models\Promotion::class => match ($this->reportable->type) {
                            'offer' => new OfferResource($this->reportable),
                            'contest' => new ContestResource($this->reportable),
                            default => null,
                        },

                    \App\Models\Event::class =>
                    new EventResource($this->reportable),

                    \App\Models\Campaign::class =>
                    new CampaignResource($this->reportable),

                    default => null,
                };
            }),
        ];
    }
}
