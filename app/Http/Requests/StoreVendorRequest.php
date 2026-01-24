<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreVendorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'vendor_id' => 'required|exists:vendors,id',
            'establishment_name' => 'required|string|max:255',
            'brand_name' => 'required|string|max:255',
            'phone_number' => [
                'required',
                'string',
                'regex:/^\+?[0-9]{10,15}$/',
                Rule::unique('vendors', 'phone_number')->ignore($this->vendor_id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('vendors', 'email')->ignore($this->vendor_id),
            ],
            'dob' => 'required|date|before:today',
            'category_ids' => 'required|array|min:1',
            'category_ids.*' => 'required|integer|exists:categories,id',
            'establishment_address' => 'required|string',
            'outlet_address' => 'required|string',
            'gst_number' => 'nullable|string|max:50',
            'gst_certificate' => 'nullable|image|mimes:jpg,jpeg,png,pdf|max:10240',
        ];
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
