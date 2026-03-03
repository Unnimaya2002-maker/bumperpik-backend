<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Carbon\Carbon;

class Vendor extends Authenticatable implements JWTSubject
{
    use Notifiable;

    protected $fillable = [
        'profile_code',
        'image',
        'name',
        // 'subscription_id',
        'establishment_name',
        'brand_name',
        'phone_number',
        'email',
        'dob',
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
        'latitude',
        'longitude',
        'device_token',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($vendor) {
            if (!$vendor->profile_code) {
                $lastCode = static::latest('id')->value('profile_code');

                if ($lastCode) {
                    $numberPart = (int) substr($lastCode, 2);
                    $newNumberPart = $numberPart + 1;
                    $vendor->profile_code = 'BP' . str_pad($newNumberPart, 4, '0', STR_PAD_LEFT);
                } else {
                    $vendor->profile_code = 'BP0001';
                }
            }
        });
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [];
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_vendor');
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
        return $this->hasOne(SubscribeAdsSubscription::class)
            ->where('status', 1)
            ->where('start_date', '<=', Carbon::now())
            ->where('end_date', '>=', Carbon::now());
    }

    public function vendorSubscriptions()
    {
        return $this->hasMany(VendorSubscription::class);
    }

    public function currentSubscription()
    {
        return $this->hasOne(VendorSubscription::class)->latestOfMany();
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
        return $this->hasOne(SubscribeAdsSubscription::class)
            ->where('status', 'active')
            ->where('start_date', '<=', Carbon::now())
            ->where('end_date', '>=', Carbon::now());
    }

    public function ads()
    {
        return $this->hasMany(VendrAd::class);
    }
}
