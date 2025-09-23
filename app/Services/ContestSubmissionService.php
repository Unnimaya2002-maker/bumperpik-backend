<?php

namespace App\Services;

use App\Models\PromotionSubmission;

class ContestSubmissionService
{
    public function getAllSubmissionContests()
    {
        return PromotionSubmission::where('customer_id', auth('customer')->id())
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
        return PromotionSubmission::create($data);
    }

    public function delete($id)
    {
        $contest_submission = PromotionSubmission::find($id);
        $contest_submission->delete();

        return $contest_submission;
    }
}