<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfferMedia extends Model
{
    protected $fillable = [
        'offer_id',
        'type',
        'file_path',
    ];

    /**
     * Relationship: Media belongs to an offer
     */
    public function offer()
    {
        return $this->belongsTo(Offer::class);
    }
}
