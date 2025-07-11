<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Customer extends Authenticatable implements JWTSubject
{
    protected $fillable = ['image','name' , 'phone_number', 'email', 'status'];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [];
    }

    public function offers()
    {
        return $this->hasMany(CartPromotion::class, 'customer_id');
    }

    public function favouritePromotions()
    {
        return $this->belongsToMany(Promotion::class, 'favourites')->withTimestamps();
    }
}
