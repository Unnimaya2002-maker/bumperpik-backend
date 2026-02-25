<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = ['reportable_id', 'reportable_type', 'customer_id', 'reason', 'details', 'reply'];

    public function reportable()
    {
        return $this->morphTo();
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function getTypeLabelAttribute(): string
    {
        if ($this->reportable_type === \App\Models\Promotion::class && $this->reportable) {
            return ucfirst($this->reportable->type);
        }

        return match ($this->reportable_type) {
            \App\Models\Event::class => 'Event',
            \App\Models\Campaign::class => 'Campaign',
            default => 'Unknown',
        };
    }
}
