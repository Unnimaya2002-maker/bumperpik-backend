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
        $vendor   = auth('vendor')->user();
        $vendorId = $vendor->id;

        return [
            'image' => 'nullable|file|mimes:jpg,jpeg,png|max:30720',
            'name' => 'nullable|string|max:255',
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
            'dob' => [
                'required',
                'date',
                function ($attribute, $value, $fail) use ($vendor) {
                    if ($vendor && $vendor->created_at) {
                        $dob = \Carbon\Carbon::parse($value);
                        $created = \Carbon\Carbon::parse($vendor->created_at);

                        if ($dob->gte($created)) {
                            $fail('The date of incorporation must be before the vendor creation date.');
                        }
                    }
                },
            ],
            'establishment_name' => 'required|string|max:255',
            'brand_name'         => 'nullable|string|max:255',
            'establishment_address' => 'nullable|string|max:500',
            'outlet_address'     => 'nullable|string|max:500',
            'gst_number'         => 'nullable|string|max:20',
            'start_time'  => 'nullable|date_format:h:i A',
            'close_time'  => 'nullable|date_format:h:i A',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'required_with:category_ids|integer|exists:categories,id',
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
