<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\DB;


class VendorAdsRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'banner' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp|max:30720',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date|before_or_equal:' . auth('vendor')->user()->activeAdsSubscription->end_date,
        ];
    }

    public function messages()
    {
        return [
            'banner.file' => 'The banner must be a valid file.',
            'banner.mimes' => 'The banner must be a file of type: jpg, jpeg, png, gif, webp.',
            'banner.max' => 'The banner may not be greater than 2MB.',
            'start_date.required' => 'The start date is required.',
            'start_date.date' => 'The start date must be a valid date.',
            'end_date.required' => 'The end date is required.',
            'end_date.date' => 'The end date must be a valid date.',
            'end_date.after_or_equal' => 'The end date must be a date after or equal to the start date.',
        ];
    }

    
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $vendor = auth('vendor')->user();

            if (!$vendor || !$vendor->activeAdsSubscription) {
                $validator->errors()->add('subscription', 'You need an active ads subscription to create an ad.');
            }

            $activeSubscription = $vendor->activeAdsSubscription;
            $features = $vendor->activeAdsSubscription->adsPackage->features ?? [];

            $limit = collect($features)->firstWhere('id', 1)->pivot['value'] ?? null;

            $periodStart = $activeSubscription->start_date;
            $periodEnd = $activeSubscription->end_date;

            if ($limit !== null && $limit !== 'Unlimited') {
                $currentOffers = DB::table('vendr_ads')
                    ->where('vendor_id', $vendor->id)
                    ->whereBetween('created_at', [$periodStart, $periodEnd])
                    ->count();

                if ($currentOffers >= (int) $limit) {
                    $validator->errors()->add('ads_limit', 'You have reached your ads upload limit.');
                }
            }
        });
    }

    protected function failedValidation(Validator $validator)
    {
        $firstError = collect($validator->errors()->all())->first();

        throw new HttpResponseException(
            response()->json([
                'code' => 422,
                'message' => $firstError,
            ], 422)
        );
    }
}
