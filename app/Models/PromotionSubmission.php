<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionSubmission extends Model
{
    protected $fillable = ['promotion_id', 'customer_id' , 'text_content', 'file_path'];

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
