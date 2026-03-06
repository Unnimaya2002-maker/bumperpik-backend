<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Campaign extends Model
{
    use SoftDeletes;

    protected $fillable = ['vendor_id', 'banner_image', 'title', 'description', 'address', 'number_of_participant', 'start_date', 'end_date', 'approval'];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function registrations()
    {
        return $this->hasMany(CampaignRegister::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (auth()->check()) {
                $model->vendor_id = auth('vendor')->id();
            }
        });
    }
}
