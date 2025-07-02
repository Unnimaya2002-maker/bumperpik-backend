<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignRegister extends Model
{
    protected $fillable = ['campaign_id', 'customer_id', 'name', 'email', 'phone'];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
