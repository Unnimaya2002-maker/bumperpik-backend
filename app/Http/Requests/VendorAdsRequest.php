<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


class VendorAdsRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'banner' => 'required|file|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ];
    }

    public function messages()
    {
        return [
            'banner.required' => 'The banner image is required.',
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
}
