<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionMedia extends Model
{
    protected $fillable = [
        'promotion_id',
        'type',
        'file_path',
    ];

    /**
     * Relationship: Media belongs to an promotion
     */
    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }
}
