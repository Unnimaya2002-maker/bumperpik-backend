<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use DB;

class CartContestResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        DB::enableQueryLog();

        return [
            'id' => $this->id,
            'customer_id' => $this->customer_id,
            'contest_id' => $this->promotion_id,
            'status' => $this->status,
            'created_at' => $this->created_at->toDateTimeString(),
            'contest' => $this->promotion ? [
                'id' => $this->promotion->id,
                'vendor_id' => $this->promotion->vendor_id,
                'phone_number' => $this->promotion->vendor->phone_number,
                'address' => $this->promotion->vendor->outlet_address,
                'opening_time' => $this->promotion->vendor->start_time,
                'closing_time' => $this->promotion->vendor->close_time,
                'title' => $this->promotion->title,
                'description' => $this->promotion->description,
                'terms' => $this->promotion->terms,
                'start_date' => $this->promotion->start_date,
                'end_date' => $this->promotion->end_date,
                'approval' => $this->promotion->approval,
                'participants' => (int) $this->promotion->no_of_participants,
                'media' => $this->promotion->media->map(function ($data) {
                    return [
                        'id' => $data->id,
                        'type' => $data->type,
                        'url' => Storage::disk('s3')->url($data->file_path),
                    ];
                }),
                'reviews' => $this->promotion->reviews ? $this->promotion->reviews->map(function ($review) {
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
                    ? $this->promotion->reviews->contains('customer_id', auth('customer')->id())
                    : false,
                'is_favourited' => auth('customer')->check()
                    ? $this->promotion->favouritedBy()->where('customer_id', auth('customer')->id())->exists()
                    : false,
            ] : null,
        ];
    }
}