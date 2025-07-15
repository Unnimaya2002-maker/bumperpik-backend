<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Faq;
use Illuminate\Support\Facades\Storage;

class FaqService
{
    public function getAll()
    {
        return Faq::query()
            ->when(auth('customer')->check(), fn($q) => $q->where('is_customer', true))
            ->when(auth('vendor')->check(), fn($q) => $q->where('is_vendor', true))
            ->latest()
            ->get();
    }
}