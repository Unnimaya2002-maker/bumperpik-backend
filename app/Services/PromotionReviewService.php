<?php

namespace App\Services;

use App\Models\PromotionReview;
use Illuminate\Support\Facades\Storage;

class PromotionReviewService
{
    public function getAll()
    {
        return PromotionReview::where('customer_id', auth('customer')->id())
            ->whereHas('promotion', function ($query) {
                $query->whereNull('deleted_at');
            })
            ->latest()->get();
    }

    public function create(array $data)
    {
        $data['customer_id'] = auth('customer')->user()->id;

        return PromotionReview::create($data);
    }

    public function update(PromotionReview $review, array $data)
    {
        $review->update($data);
        return $review;
    }

    public function delete(PromotionReview $review): void
    {
        $review->delete();
    }
}