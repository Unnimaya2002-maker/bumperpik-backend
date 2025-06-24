<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorSubscription extends Model
{
    protected $fillable = [
        'vendor_id',
        'subscription_id',
        'payment_transaction_id',
        'status',
        'start_date',
        'end_date',
    ];
}
