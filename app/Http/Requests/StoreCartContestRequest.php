<?php

namespace App\Http\Requests;

use App\Models\CartPromotion;
use Illuminate\Foundation\Http\FormRequest;

class StoreCartContestRequest extends FormRequest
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
        ];
    }

    protected function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $customerId = $this->input('customer_id');
            $contestId = $this->input('contest_id');

            $exists = CartPromotion::where('customer_id', $customerId)
                ->where('promotion_id', $contestId)
                ->whereNull('deleted_at')
                ->where('status', false)
                ->exists();

            if ($exists) {
                $validator->errors()->add('offer_id', 'You have already availed this offer.');
            }
        });
    }
}