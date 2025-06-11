<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class CartOfferResource extends JsonResource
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
            'offer_id' => $this->offer_id,
            'qr_code' => $this->qr_code,
            'status' => $this->status,
            'create_at' => $this->created_at->toDateTimeString(),
            'offer' => $this->offer ? [
                'id' => $this->offer->id,
                'vendor_id' => $this->offer->vendor_id,
                'title' => $this->offer->title,
                'heading' => $this->offer->heading,
                'subheading' => $this->offer->subheading,
                'discount' => $this->offer->discount,
                'brand_name' => $this->offer->brand_name,
                'brand_logo_url' => $this->offer->brand_logo ? Storage::disk('s3')->url($this->offer->brand_logo) : null,
                'description' => $this->offer->description,
                'terms' => $this->offer->terms,
                'start_date' => $this->offer->start_date,
                'end_date' => $this->offer->end_date,
                'approval' => $this->offer->approval,
                'quantity' => (int)$this->offer->quantity,
                'media' => $this->offer->media->map(function ($data) {
                    return [
                        'id' => $data->id,
                        'type' => $data->type,
                        'url' => Storage::disk('s3')->url($data->file_path),
                    ];
                }),
            ] : null,
        ];
    }
}
