<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionReview extends Model
{
    protected $fillable = [
        'promotion_id',
        'customer_id',
        'rating',
        'review',
    ];

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
