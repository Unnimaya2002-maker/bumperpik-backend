<?php

namespace App\Http\Requests;

use App\Models\Promotion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreOfferRequest extends FormRequest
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
            'vendor_id' => 'required|exists:vendors,id',
            'sub_category_id' => 'nullable|exists:categories,id',
            'offer_template' => 'nullable|string',
            'image_appearance' => 'nullable|string',
            'heading' => 'nullable|string',
            'subheading' => 'nullable|string',
            'discount' => 'nullable|string',
            'brand_name' => 'nullable|string',
            'brand_logo' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'terms' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'quantity' => 'nullable|integer|min:1',
            'is_unlimited' => 'nullable|boolean',
            'media.*' => 'nullable|file|mimes:jpg,jpeg,png,mp4|max:51200',
            'delete_media_ids' => 'nullable|array',
            'delete_media_ids.*' => 'nullable|integer|exists:promotion_media,id',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $vendor = auth('vendor')->user();

            if (!$vendor || !$vendor->activeSubscription || !$vendor->activeSubscription->subscription) {
                $validator->errors()->add('subscription', 'Active subscription not found. Please subscribe your account first.');
                return;
            }

            $activeSubscription = $vendor->activeSubscription;
            $features = $vendor->activeSubscription->subscription->features ?? [];

            $limit = collect($features)->firstWhere('name', 'Offer upload per quarter')->pivot['value'] ?? null;

            $periodStart = $activeSubscription->start_date;
            $periodEnd = $activeSubscription->end_date;

            if ($limit !== null && $limit !== 'Unlimited') {
                $currentOffers = Promotion::withTrashed()
                    ->where('vendor_id', $vendor->id)
                    ->whereBetween('created_at', [$periodStart, $periodEnd])
                    ->count();

                if ($currentOffers >= (int) $limit) {
                    $validator->errors()->add('offer_limit', 'You have reached your offer upload limit.');
                }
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
