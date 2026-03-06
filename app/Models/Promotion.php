<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Promotion extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'type',
        'vendor_id',
        'sub_category_id',
        'template',
        'image_appearance',
        'heading',
        'subheading',
        'discount_type',
        'discount',
        'brand_name',
        'brand_logo',
        'winner_limit',
        'minimum_purchase_limit',
        'claim_count',
        'how_it_works_video',
        'no_of_participants',
        'winner_price_1st',
        'winner_price_2nd',
        'winner_price_3rd',
        'select_winner',
        'title',
        'description',
        'terms',
        'start_date',
        'end_date',
        'approval',
        'rejection_reason',
        'quantity',
        'is_required_file',
        'is_unlimited',
        'expiry_notified',
        'deleted_at',
        'deleted_reason',
    ];

    /**
     * Relationship: Promotion belongs to a vendor
     */
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    /**
     * Relationship: Promotion belongs to a sub category
     */
    public function subCategory()
    {
        return $this->belongsTo(Category::class, 'sub_category_id');
    }

    /**
     * Relationship: Promotion has many media items
     */
    public function media()
    {
        return $this->hasMany(PromotionMedia::class);
    }

    public function carts()
    {
        return $this->hasMany(CartPromotion::class, 'promotion_id');
    }

    public function reviews()
    {
        return $this->hasMany(PromotionReview::class);
    }

    public function submissions()
    {
        return $this->hasMany(PromotionSubmission::class);
    }

    public function registrations()
    {
        return $this->hasMany(PromotionRegistration::class);
    }

    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating');
    }

    protected $appends = ['average_rating'];

    public function favouritedBy()
    {
        return $this->belongsToMany(Customer::class, 'favourites')->withTimestamps();
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (auth()->check()) {
                $model->vendor_id = auth('vendor')->id();
            }
        });
    }
}
