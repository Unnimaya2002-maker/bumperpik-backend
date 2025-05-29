<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    protected $fillable = [
        'vendor_id',
        'offer_template',
        'image_appearance',
        'heading',
        'discount',
        'brand_name',
        'brand_logo',
        'title',
        'description',
        'terms',
        'start_date',
        'end_date',
        'approval',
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
}
