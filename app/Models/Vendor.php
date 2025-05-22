<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Vendor extends Authenticatable implements JWTSubject
{
    protected $fillable = [
        'establishment_name',
        'brand_name',
        'phone_number',
        'email',
        'category',
        'establishment_address',
        'outlet_address',
        'gst_number',
        'gst_certificate',
        'status'
    ];
    
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [];
    }
}
