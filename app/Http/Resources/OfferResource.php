<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class OfferResource extends JsonResource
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
            'vendor_id' => $this->vendor_id,
            'title' => $this->title,
            'heading' => $this->heading,
            'discount' => $this->discount,
            'brand_name' => $this->brand_name,
            'brand_logo_url' => $this->brand_logo ? Storage::disk('s3')->url($this->brand_logo) : null,
            'description' => $this->description,
            'terms' => $this->terms,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'media' => $this->media->map(function ($item) {
                return [
                    'type' => $item->type,
                    'url' => Storage::disk('s3')->url($item->file_path),
                ];
            }),
        ];
    }
}
