<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class OfferDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        echo "hii";
        $isExpired = $this->end_date && \Carbon\Carbon::parse($this->end_date)->isPast();

        $now = \Carbon\Carbon::now();
        $startDate = \Carbon\Carbon::parse($this->start_date);
        $endDate = $this->end_date ? \Carbon\Carbon::parse($this->end_date) : null;
        $isActive = $startDate->lte($now) && (!$endDate || $endDate->gte($now));
        dd(\App\Models\CartPromotion::where('promotion_id', $this->id)->where('status', 1)->count());
        $data = [
            'id' => $this->id,
            'vendor_id' => $this->vendor_id,
            'phone_number' => $this->vendor->phone_number,
            'address' => $this->vendor->outlet_address,
            'opening_time' => $this->vendor->start_time,
            'closing_time' => $this->vendor->close_time,
            'sub_category_id' => $this->sub_category_id,
            'offer_template' => $this->template,
            'image_appearance' => $this->image_appearance,
            'title' => $this->title,
            'heading' => $this->heading,
            'subheading' => $this->subheading,
            'discount' => $this->discount,
            'brand_name' => $this->brand_name,
            'brand_logo_url' => $this->brand_logo ? Storage::disk('s3')->url($this->brand_logo) : null,
            'description' => $this->description,
            'terms' => $this->terms,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'average_rating' => $this->average_rating,
            'approval' => $this->approval,
            //'quantity' => (int)$this->quantity,
            'quantity' => max(0, (int)$this->quantity - \App\Models\CartPromotion::where('promotion_id', $this->id)->where('status', 1)->count()),
            'is_unlimited' => $this->is_unlimited,
            'expire' => $isExpired,
            'status' => $isActive ? 'active' : 'inactive',
            'media' => $this->media->map(function ($item) {
                return [
                    'id' => $item->id,
                    'type' => $item->type,
                    'url' => Storage::disk('s3')->url($item->file_path),
                ];
            }),
            'reviews' => $this->reviews ? $this->reviews->map(function ($review) {
                return [
                    'id' => $review->id,
                    'promotion_id' => $review->promotion_id,
                    'customer_id' => $review->customer_id,
                    'customer_name' => $review->customer->name,
                    'rating' => $review->rating,
                    'review' => $review->review,
                ];
            }) : [],
            'is_reviewed' => auth('customer')->check()
                ? $this->reviews->contains('customer_id', auth('customer')->id())
                : false,
        ];

        if (auth('customer')->check()) {
            $data['is_favourited'] = $this->favouritedBy()
                ->where('customer_id', auth('customer')->id())
                ->exists();
        }

        return $data;
    }
}
