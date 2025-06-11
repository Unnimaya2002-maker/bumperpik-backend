<?php

namespace App\Http\Requests;

use App\Models\CartOffer;
use Illuminate\Foundation\Http\FormRequest;

class StoreCartOfferRequest extends FormRequest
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
            'customer_id' => 'required|exists:customers,id',
            'offer_id' => 'required|exists:offers,id',
            'qr_code' => 'required|string',
        ];
    }

    protected function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $customerId = $this->input('customer_id');
            $offerId = $this->input('offer_id');

            $exists = CartOffer::where('customer_id', $customerId)
                ->where('offer_id', $offerId)
                ->whereNull('deleted_at')
                ->where('status', false)
                ->exists();

            if ($exists) {
                $validator->errors()->add('offer_id', 'You have already availed this offer.');
            }
        });
    }
}
