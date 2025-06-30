<?php

namespace App\Services;

use App\Models\EventRegister;
use Illuminate\Support\Facades\Storage;

class EventRegisterService
{
    public function getAll()
    {
        return EventRegister::latest()->get();
    }

    public function getAllCustomerSpecific()
    {
        return EventRegister::where('customer_id', auth('customer')->id())->latest()->get();
    }

    public function create(array $data)
    {
        $data['customer_id'] = auth('customer')->user()->id;
        return EventRegister::create($data);
    }

    public function update(EventRegister $eventRegister, array $data)
    {
        $eventRegister->update($data);
        return $eventRegister;
    }

    public function delete(EventRegister $eventRegister): void
    {
        $eventRegister->delete();
    }
}