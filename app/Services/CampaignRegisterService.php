<?php

namespace App\Services;

use App\Models\CampaignRegister;
use Illuminate\Support\Facades\Storage;

class CampaignRegisterService
{
    public function getAll()
    {
        return CampaignRegister::latest()->get();
    }

    public function getAllCustomerSpecific()
    {
        return CampaignRegister::where('customer_id', auth('customer')->id())
            ->whereHas('campaign', function ($query) {
                $query->whereNull('deleted_at');
            })
            ->latest()->get();
    }

    public function create(array $data)
    {
        $data['customer_id'] = auth('customer')->user()->id;
        return CampaignRegister::create($data);
    }

    public function update(CampaignRegister $campaignRegister, array $data)
    {
        $campaignRegister->update($data);
        return $campaignRegister;
    }

    public function delete(CampaignRegister $campaignRegister): void
    {
        $campaignRegister->delete();
    }
}