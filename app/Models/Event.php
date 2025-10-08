<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'vendor_id',
        'banner_image',
        'title',
        'description',
        'address',
        'city',
        'start_date',
        'start_time',
        'end_date',
        'end_time',
        'facebook_link',
        'instagram_link',
        'youtube_link',
        'event_start_notified',
        'approval',
        'is_blocked',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
