<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionRegistration extends Model
{
    protected $fillable = ['promotion_id', 'customer_id', 'name', 'email', 'phone_number', 'position', 'winner'];

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function submissions()
    {
        return $this->hasMany(PromotionSubmission::class, 'customer_id', 'customer_id')
            ->where('promotion_id', $this->promotion_id);
    }
}
