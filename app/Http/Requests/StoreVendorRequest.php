<?php

namespace App\Http\Requests;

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
            'establishment_name' => 'required|string|max:255',
            'brand_name' => 'required|string|max:255',
            'phone_number' => 'required|string|regex:/^\+?[0-9]{10,15}$/|unique:vendors,phone_number',
            'email' => 'required|email|max:255',
            'category_id' => 'required|exists:categories,id',
            'establishment_address' => 'required|string',
            'outlet_address' => 'required|string',
            'gst_number' => 'nullable|string|max:50',
            'gst_certificate' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'code' => 422,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422)
        );
    }
}