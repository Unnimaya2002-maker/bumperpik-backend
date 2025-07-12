<?php

namespace App\Http\Requests;

use App\Models\PromotionReview;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StorePromotionReviewRequest extends FormRequest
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
            'promotion_id' => 'required|exists:promotions,id',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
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

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $customerId = auth('customer')->id();
            $promotionId = $this->input('promotion_id');

            $exists = PromotionReview::where('customer_id', $customerId)
                ->where('promotion_id', $promotionId)
                ->exists();

            if ($exists) {
                $validator->errors()->add('promotion_id', 'You have already submitted a review for this promotion.');
            }
        });
    }
}
