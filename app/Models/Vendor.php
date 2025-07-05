<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Carbon\Carbon;

class Vendor extends Authenticatable implements JWTSubject
{
    protected $fillable = [
        'image',
        'name',
        // 'subscription_id',
        'establishment_name',
        'brand_name',
        'phone_number',
        'email',
        'category_id',
        'establishment_address',
        'outlet_address',
        'shop_opening_time',
        'shop_closing_time',
        'gst_number',
        'gst_certificate',
        'status',
        'approval',
        'rejection_reason',
        'start_time',
        'close_time',
    ];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function adsubscription()
    {
        return $this->hasOne(SubscribeAdsSubscriptions::class)
            ->where('status', 1)
            ->where('start_date', '<=', Carbon::now())
            ->where('end_date', '>=', Carbon::now());
    }

    public function activeSubscription()
    {
        return $this->hasOne(VendorSubscription::class)
            ->where('status', 1)
            ->where('start_date', '<=', Carbon::now())
            ->where('end_date', '>=', Carbon::now());
    }

    public function activeAdsSubscription()
    {
        return $this->hasOne(SubscribeAdsSubscriptions::class)
            ->where('status', 'active')
            ->where('start_date', '<=', Carbon::now())
            ->where('end_date', '>=', Carbon::now());
    }
}
