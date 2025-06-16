<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Offer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'vendor_id',
        'offer_template',
        'image_appearance',
        'heading',
        'subheading',
        'discount',
        'brand_name',
        'brand_logo',
        'title',
        'description',
        'terms',
        'start_date',
        'end_date',
        'approval',
        'rejection_reason',
        'quantity',
        'deleted_at',
        'deleted_reason',
    ];

    /**
     * Relationship: Offer belongs to a vendor
     */
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    /**
     * Relationship: Offer has many media items
     */
    public function media()
    {
        return $this->hasMany(OfferMedia::class);
    }

    public function customer()
    {
        return $this->hasMany(CartOffer::class, 'offer_id');
    }
}
