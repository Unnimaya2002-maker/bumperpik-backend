<?php

namespace App\Services;

use App\Helpers\Helper;
use App\Models\Event;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class EventService
{
    public function getAll()
    {
        return Event::latest()->get();
    }

    public function approvedAll()
    {
        return Event::where('approval', 'approved')
            ->whereNotNull('vendor_id') // exluding admin
            ->where('is_blocked', 0)
            ->latest()
            ->get();
    }

    public function approvedAllSameCity()
    {
        $customer = auth('customer')->user();

        $customerCity = strtolower(trim($customer->city));
        $lat = $customer->latitude;
        $lng = $customer->longitude;

        $apiKey = 'AIzaSyDw3WJAKHXiTG95PFFABnulYNso8AIHyEw';

        $response = Http::get("https://maps.googleapis.com/maps/api/geocode/json", [
            'latlng' => $lat . ',' . $lng,
            'key' => $apiKey,
        ]);

        $customerApiCity = null;

        if ($response->successful()) {
            $geoData = $response->json();

            foreach ($geoData['results'][0]['address_components'] as $component) {
                if (in_array('locality', $component['types'])) {
                    $customerApiCity = strtolower($component['long_name']);
                    break;
                }
            }
        }

        $events = Event::where('approval', 'approved')
            ->where('is_blocked', 0)
            ->whereNull('vendor_id')
            ->whereNotNull('city')
            ->where('city', '!=', '')
            ->where(function ($query) use ($customerCity, $customerApiCity) {
                $query->whereRaw('LOWER(city) LIKE ?', ['%' . $customerCity . '%']);
                if ($customerApiCity) {
                    $query->orWhereRaw('LOWER(city) LIKE ?', ['%' . $customerApiCity . '%']);
                }
            })
            ->latest()
            ->get();

        return $events;
    }

    public function approvedAllNearBy()
    {
        $customerLat = auth('customer')->user()->latitude;
        $customerLng = auth('customer')->user()->longitude;

        $events = Event::where('approval', 'approved')->where('is_blocked', 0)->latest()->get();

        $events->each(function ($event) use ($customerLat, $customerLng) {
            $vendor = $event->vendor;
            $event->distance = Helper::geo_distance(
                $customerLat,
                $customerLng,
                $vendor->latitude ?? 0,
                $vendor->longitude ?? 0,
                'K'
            );
        });

        $distanceFilter = 250;

        if ($distanceFilter) {
            $events = $events->filter(function ($event) use ($distanceFilter) {
                return $event->distance <= (int) $distanceFilter;
            })->values();
        }

        return $events;
    }

    public function getAllVendorSpecific()
    {
        return Event::where('vendor_id', auth('vendor')->id())->latest()->get();
    }

    public function getSearch($events, $search = null)
    {
        if ($search) {
            $search = strtolower($search);
            return $events->filter(function ($event) use ($search) {
                return stripos($event->title, $search) !== false ||
                    stripos($event->description, $search) !== false;
            })->values(); // reindex keys
        }

        return $events;
    }

    public function create(array $data, $brandImage = null)
    {
        if ($brandImage) {
            $data['banner_image'] = Storage::disk('s3')->putFile('events/brand_image', $brandImage);
        }

        $data['vendor_id'] = auth('vendor')->user()->id;

        $data['start_date'] = \Carbon\Carbon::createFromFormat('d-m-Y', $data['start_date'])->format('Y-m-d');
        $data['end_date'] = isset($data['end_date'])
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

            $data['banner_image'] = Storage::disk('s3')->putFile('events/brand_image', $brandImage);
        }

        $data['start_date'] = \Carbon\Carbon::createFromFormat('d-m-Y', $data['start_date'])->format('Y-m-d');
        $data['end_date'] = isset($data['end_date'])
            ? \Carbon\Carbon::createFromFormat('d-m-Y', $data['end_date'])->format('Y-m-d')
            : null;

        $event->update($data);
        return $event;
    }

    public function delete(Event $event): void
    {
        $event->delete();
    }
}
