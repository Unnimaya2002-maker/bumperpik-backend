<?php

namespace App\Services;

use App\Models\PromotionRegistration;

class ContestRegistrationService
{
    public function getAllRegistrationContests()
    {
        return PromotionRegistration::where('customer_id', auth('customer')->id())
            ->whereHas('promotion', function ($query) {
                $query->where('type', 'contest');
            })
            ->latest()
            ->get();
    }

    public function create($data)
    {
        $data['customer_id'] = auth('customer')->id();
        $data['promotion_id'] = $data['contest_id'];
        return PromotionRegistration::create($data);
    }

    public function delete($id)
    {
        $contest_registeration = PromotionRegistration::find($id);
        $contest_registeration->delete();

        return $contest_registeration;
    }
}
