<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    protected $fillable = ['name', 'type'];

    public function subscriptions()
    {
        return $this->belongsToMany(Subscription::class, 'subscription_feature_access')
            ->withPivot('value', 'sort_order')
            ->withTimestamps();
    }
}