<?php

namespace App\Http\Requests;

use App\Models\CartPromotion;
use App\Models\PromotionRegistration;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreContestRegistrationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth('customer')->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'contest_id' => 'required|exists:promotions,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|regex:/^\+?[0-9]{10,15}$/',
        ];
    }

    protected function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $customerId = auth('customer')->id();
            $contestId = $this->input('contest_id');

            $exists = PromotionRegistration::where('customer_id', $customerId)
                ->where('promotion_id', $contestId)
                ->exists();

            if ($exists) {
                $validator->errors()->add('offer_id', 'You have already register this contest.');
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