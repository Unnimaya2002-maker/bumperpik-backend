<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Vendor extends Authenticatable implements JWTSubject
{
    protected $fillable = [
        'image',
        'name',
        'subscription_id',
        'establishment_name',
        'brand_name',
        'phone_number',
        'email',
        'category_id',
        'establishment_address',
        'outlet_address',
        'gst_number',
        'gst_certificate',
        'status',
        'approval',
        'rejection_reason'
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
}
