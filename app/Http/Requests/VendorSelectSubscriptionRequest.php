<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class VendorSelectSubscriptionRequest extends FormRequest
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
        return [
            'subscription_id' => 'required|exists:subscriptions,id',
        ];
    }

    public function prepareForValidation()
    {
        $vendor = auth('vendor')->user();

        if ($vendor && $vendor->subscription_id) {
            throw new HttpResponseException(
                response()->json([
                    'code' => 403,
                    'message' => 'You have already selected a subscription plan.',
                ], 403)
            );
        }
    }

    /**
     * Handle a failed validation attempt.
     */

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'code' => 422,
                'message' => 'Invalid subscription request',
                'errors' => $validator->errors()
            ], 422)
        );
    }
}
