<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VendrAds extends Model
{
    use HasFactory;

    protected $table = 'vendr_ads';

    protected $fillable = [
        'vendor_id',
        'banner_image',
        'start_date',
        'end_date',
    ];

    /**
     * Relationship: VendrAds belongs to a vendor
     */
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
    /**
     * Relationship: VendrAds has many media items
     */

}
