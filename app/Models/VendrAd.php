<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VendrAd extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'banner_image',
        'start_date',
        'end_date',
        'is_blocked',
        'approval',
        'rejection_reason',
    ];

    /**
     * Relationship: VendrAd belongs to a vendor
     */
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
