<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionRegistration extends Model
{
    protected $fillable = ['promotion_id', 'customer_id', 'name', 'email', 'phone_number',];

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
