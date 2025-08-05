<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CartPromotion extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'promotion_id',
        'customer_id',
        'qr_code',
        'status',
        'redeem_reminded_at',
    ];

    public function promotion()
    {
        return $this->belongsTo(Promotion::class, 'promotion_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}
