<?php

namespace App\Services;

use App\Models\Event;
use Illuminate\Support\Facades\Storage;

class EventService
{
    public function getAll()
    {
        return Event::latest()->get();
    }

    public function getAllVendorSpecific()
    {
        return Event::where('vendor_id', auth('vendor')->id())->latest()->get();
    }

    public function create(array $data, $brandImage = null)
    {
        // dd($data);
        if ($brandImage) {
            $data['banner_image'] = Storage::disk('s3')->putFile('events/brand_image', $brandImage, 'public');
        }

        $data['vendor_id'] = auth('vendor')->user()->id;

        $data['start_date'] = isset($data['start_date']) && $data['start_date']
            ? \Carbon\Carbon::createFromFormat('d-m-Y', $data['start_date'])->format('Y-m-d')
            : null;
        $data['end_date'] = isset($data['end_date']) && $data['end_date']
            ? \Carbon\Carbon::createFromFormat('d-m-Y', $data['end_date'])->format('Y-m-d')
            : null;

        return Event::create($data);
    }

    public function update(Event $event, array $data, $brandImage = null)
    {
        if ($brandImage) {
            if ($event->banner_image && Storage::disk('s3')->exists($event->banner_image)) {
                Storage::disk('s3')->delete($event->banner_image);
            }

            $data['banner_image'] = Storage::disk('s3')->putFile('events/brand_image', $brandImage, 'public');
        }

        $data['start_date'] = \Carbon\Carbon::createFromFormat('d-m-Y', $data['start_date'])->format('Y-m-d');
        $data['end_date'] = isset($data['end_date'])
            ? \Carbon\Carbon::createFromFormat('d-m-Y', $data['end_date'])->format('Y-m-d')
            : null;

        $event->update($data);
        return $event;
    }

    public function softDelete(Event $event): void
    {
        $event->delete();
    }
}
