<?php

namespace App\Http\Requests;

use App\Models\Vendor;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Auth\Access\AuthorizationException;

class VendorSendOtpRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return !auth('vendor')->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'phone_number' => 'required|regex:/^\+?[0-9]{10,15}$/',
        ];
    }

    public function prepareForValidation()
    {
        $phone = $this->input('phone_number');

        if ($phone) {
            $vendor = Vendor::where('phone_number', $phone)->first();

            if (!$vendor) {
                abort(response()->json([
                    'code' => 404,
                    'message' => 'Vendor not found.',
                ], 404));
            }

            if ($vendor->status != 1) {
                abort(response()->json([
                    'code' => 403,
                    'message' => 'Vendor account is inactive.',
                ], 403));
            }

            if (strtolower($vendor->approval) !== 'accepted') {
                abort(response()->json([
                    'code' => 403,
                    'message' => "Your approval status is '{$vendor->approval}'.",
                ], 403));
            }
        }
    }

    protected function failedAuthorization()
    {
        throw new AuthorizationException('You are already logged in.');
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