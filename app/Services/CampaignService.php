<?php

namespace App\Services;

use App\Models\Campaign;
use Illuminate\Support\Facades\Storage;

class CampaignService
{
    public function getAll()
    {
        return Campaign::latest()->get();
    }

    public function approvedAll()
    {
        return Campaign::where('approval', 'approved')->latest()->get();
    }

    public function getAllVendorSpecific()
    {
        return Campaign::where('vendor_id', auth('vendor')->id())->latest()->get();
    }

    public function getSearch($campaigns, $search = null)
    {
        if ($search) {
            $search = strtolower($search);
            return $campaigns->filter(function ($campaign) use ($search) {
                return stripos($campaign->title, $search) !== false ||
                    stripos($campaign->description, $search) !== false;
            })->values(); // reindex keys
        }

        return $campaigns;
    }

    public function create(array $data, $brandImage = null)
    {
        if ($brandImage) {
            $data['banner_image'] = Storage::disk('s3')->putFile('campaigns/brand_image', $brandImage);
        }

        $data['vendor_id'] = auth('vendor')->user()->id;

        $data['start_date'] = \Carbon\Carbon::createFromFormat('d-m-Y', $data['start_date'])->format('Y-m-d');
        $data['end_date'] = isset($data['end_date'])
            ? \Carbon\Carbon::createFromFormat('d-m-Y', $data['end_date'])->format('Y-m-d')
            : null;

        return Campaign::create($data);
    }

    public function update(Campaign $campaign, array $data, $brandImage = null)
    {
        if ($brandImage) {
            if ($campaign->banner_image && Storage::disk('s3')->exists($campaign->banner_image)) {
                Storage::disk('s3')->delete($campaign->banner_image);
            }

            $data['banner_image'] = Storage::disk('s3')->putFile('campaigns/brand_image', $brandImage);
        }

        $data['start_date'] = \Carbon\Carbon::createFromFormat('d-m-Y', $data['start_date'])->format('Y-m-d');
        $data['end_date'] = isset($data['end_date'])
            ? \Carbon\Carbon::createFromFormat('d-m-Y', $data['end_date'])->format('Y-m-d')
            : null;

        $campaign->update($data);
        return $campaign;
    }

    public function softDelete(Campaign $campaign): void
    {
        $campaign->delete();
    }
}
