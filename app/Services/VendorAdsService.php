<?php


namespace App\Services;

use App\Models\Event;
use Illuminate\Support\Facades\Storage;
use App\Models\VendrAds;
use App\Models\SubscribeAdsSubscriptions;

class VendorAdsService
{
    public function getAll()
    {
        return VendrAds::latest()->get();
    }

    public function getAllVendorSpecific()
    {
        return VendrAds::where('vendor_id', auth('vendor')->id())->latest()->get();
    }

    public function create(array $data, $bannerImage = null)
    {
        // dd($data);
        if ($data['banner']) {
            $data['banner_image'] = Storage::disk('s3')->putFile('vendr_ads/banner_image', $data['banner'], 'public');
        }

        $data['vendor_id'] = auth('vendor')->user()->id;

        $data['start_date'] = \Carbon\Carbon::createFromFormat('d-m-Y', $data['start_date'])->format('Y-m-d');
        $data['end_date'] = isset($data['end_date'])
            ? \Carbon\Carbon::createFromFormat('d-m-Y', $data['end_date'])->format('Y-m-d')
            : null;

        return VendrAds::create($data);
    }

    public function update($id, array $data)
    {
        $ad = VendrAds::find($id);
        if (!$ad) {
            return false;
        }

        if (isset($data['banner']) && $data['banner']) {
            // Delete old banner if exists
            if ($ad->banner_image && Storage::disk('s3')->exists($ad->banner_image)) {
                Storage::disk('s3')->delete($ad->banner_image);
            }
            $data['banner_image'] = Storage::disk('s3')->putFile('vendr_ads/banner_image', $data['banner'], 'public');
        }

        if (isset($data['start_date'])) {
            $data['start_date'] = \Carbon\Carbon::createFromFormat('d-m-Y', $data['start_date'])->format('Y-m-d');
        }
        if (isset($data['end_date'])) {
            $data['end_date'] = $data['end_date']
                ? \Carbon\Carbon::createFromFormat('d-m-Y', $data['end_date'])->format('Y-m-d')
                : null;
        }

        $ad->update($data);

        return $ad;
    }

    public function find($id)
    {
        // dd(VendrAds::find($id));
        return VendrAds::find($id);
    }

    public function delete($id)
    {
        $ad = VendrAds::find($id);
        if ($ad) {
            // Optionally delete banner image from storage
            if ($ad->banner_image && Storage::disk('s3')->exists($ad->banner_image)) {
                Storage::disk('s3')->delete($ad->banner_image);
            }
            return $ad->delete();
        }
        return false;
    }
}
