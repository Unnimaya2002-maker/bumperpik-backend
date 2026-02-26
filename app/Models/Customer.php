<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Customer extends Authenticatable implements JWTSubject
{
    use Notifiable;

    protected $fillable = ['image','name' , 'phone_number', 'email', 'latitude', 'longitude', 'city', 'device_token', 'status','dob'];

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
        return $this->hasMany(CartPromotion::class, 'customer_id')->where('type', 'offer');
    }


    public function cart_offers()
    {
        // return $this->hasMany(CartPromotion::class, 'customer_id')
        //     ->withoutTrashed()
        //     ->whereHas('promotion', function ($q) {
        //         $q->where('type', 'offer')->withoutTrashed();
        //     });
            return $this->hasMany(CartPromotion::class, 'customer_id')
            ->whereNull('deleted_at')
            ->whereHas('promotion', function ($q) {
                $q->where('type', 'offer')
                ->whereNull('deleted_at');
            });
    }

    public function favouritePromotions()
    {
        return $this->belongsToMany(Promotion::class, 'favourites')->withTimestamps();
    }

    public function promotionSubmissions()
    {
        return $this->hasMany(PromotionSubmission::class);
    }

    public function promotionRegistrations()
    {
        return $this->hasMany(PromotionRegistration::class);
    }
}
