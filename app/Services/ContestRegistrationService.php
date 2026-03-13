<?php

namespace App\Services;

use App\Helpers\Helper;
use App\Models\Customer;
use App\Models\PromotionRegistration;
use App\Models\PromotionSubmission;

class ContestRegistrationService
{
    public function getAllRegistrationContests()
    {
        return PromotionRegistration::where('customer_id', auth('customer')->id())
            ->whereHas('promotion', function ($query) {
                $query->where('type', 'contest')->whereNull('deleted_at');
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

    public function winners(array $data)
    {

        foreach ($data['registration_ids'] as $key => $registration_id) {
            $contest_registeration = PromotionRegistration::whereHas('promotion', function ($query) {
                $query->whereNull('deleted_at');
            })->findOrFail($registration_id);
            $contest_registeration->position = $data['positions'][$key];
            $contest_registeration->winner = $data['winners'][$key];
            $contest_registeration->save();

            if ($data['winners'][$key] == '1') {
                Helper::sendMasterNotification(Customer::find($contest_registeration->customer_id), 'contest_winners', ['id' => $contest_registeration->promotion_id, 'type' => 'contest_winners']);
            }

            Helper::sendMasterNotification(Customer::find($contest_registeration->customer_id), 'contest_positions', ['id' => $contest_registeration->promotion_id, 'type' => 'contest_positions']);
        }
    }

    public function delete($id)
    {
        $contest_registeration = PromotionRegistration::find($id);
        PromotionSubmission::where('promotion_id', $contest_registeration->promotion_id)
            ->where('customer_id', auth('customer')->id())
            ->delete();
            
        $contest_registeration->delete();

        return $contest_registeration;
    }
}
