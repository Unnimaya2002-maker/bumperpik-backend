<?php

namespace App\Services;

use App\Models\PromotionSubmission;
use Illuminate\Support\Facades\Storage;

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

    public function create(array $data, $file_path = null)
    {
        $data['customer_id'] = auth('customer')->id();
        $data['promotion_id'] = $data['contest_id'];
        if ($file_path) {
            $data['file_path'] = Storage::disk('s3')->putFile('contest/brand_logos', $file_path);
        }
        return PromotionSubmission::create($data);
    }

    public function delete($id)
    {
        $contest_submission = PromotionSubmission::find($id);
        $contest_submission->delete();

        return $contest_submission;
    }
}