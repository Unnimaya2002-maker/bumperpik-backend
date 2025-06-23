<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateVendorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth('vendor')->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $vendorId = auth('vendor')->user()->id;

        return [
            'image' => 'nullable|file|mimes:jpg,jpeg,png|max:51200',
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('vendors', 'email')->ignore($vendorId),
            ],
            'phone_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('vendors', 'phone_number')->ignore($vendorId),
            ],
            'establishment_name' => 'required|string|max:255',
            'brand_name'         => 'required|string|max:255',
            'establishment_address' => 'required|string|max:500',
            'outlet_address'     => 'required|string|max:500',
            'gst_number'         => 'nullable|string|max:20',
            'shop_opening_time'  => 'required|date_format:H:i',
            'shop_closing_time'  => 'required|date_format:H:i|after:shop_opening_time',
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
