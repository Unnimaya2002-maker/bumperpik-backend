<?php


namespace App\Services;

use Illuminate\Support\Facades\Storage;
use App\Models\VendrAd;

class VendorAdsService
{
    public function getAll()
    {
        return VendrAd::latest()->get();
    }

    public function getAllVendorSpecific()
    {
        return VendrAd::where('vendor_id', auth('vendor')->id())->latest()->get();
    }

    public function create(array $data, $bannerImage = null)
    {
        // dd($data);
        if ($bannerImage) {
            $data['banner_image'] = Storage::disk('s3')->putFile('vendr_ads/banner_image', $bannerImage, 'public');
        }

        $data['vendor_id'] = auth('vendor')->user()->id;

        $data['start_date'] = \Carbon\Carbon::createFromFormat('d-m-Y', $data['start_date'])->format('Y-m-d');
        $data['end_date'] = isset($data['end_date'])
            ? \Carbon\Carbon::createFromFormat('d-m-Y', $data['end_date'])->format('Y-m-d')
            : null;

        return VendrAd::create($data);
    }

    public function update($id, array $data, $bannerImage = null)
    {
        $ad = VendrAd::find($id);
        if (!$ad) {
            return false;
        }

        if (isset($bannerImage) && $bannerImage) {
            // Delete old banner if exists
            if ($ad->banner_image && Storage::disk('s3')->exists($ad->banner_image)) {
                Storage::disk('s3')->delete($ad->banner_image);
            }
            $data['banner_image'] = Storage::disk('s3')->putFile('vendr_ads/banner_image', $bannerImage, 'public');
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
        // dd(VendrAd::find($id));
        return VendrAd::find($id);
    }

    public function delete($id)
    {
        $ad = VendrAd::find($id);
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
