<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdsFeature extends Model
{
    protected $fillable = ['name', 'type'];

    public function packages()
    {
        return $this->belongsToMany(AdsPackage::class, 'ads_package_feature_access')
                    ->withPivot('value')
                    ->withTimestamps();
    }
}
