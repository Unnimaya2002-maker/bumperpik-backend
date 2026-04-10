<?php

namespace App\Http\Requests;

use App\Models\Promotion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreScratchCardRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'discount_type' => 'required|in:flat,percentage',
            'discount' => 'required|string',
            'winner_limit' => 'required|integer|min:1',
            'minimum_purchase_limit' => 'required|numeric|min:0',
            'claim_count' => 'required|integer|min:0',
            'how_it_works_video' => 'required|file|mimes:mp4|max:30720',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'terms' => 'required|string',
            'media.*' => 'nullable|file|mimes:jpg,jpeg,png,mp4|max:30720',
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

            $limit = collect($features)->firstWhere('id', 7)->pivot['value'] ?? null;

            $periodStart = $activeSubscription->start_date;
            $periodEnd = $activeSubscription->end_date;

            if ($limit !== null && $limit !== 'Unlimited') {
                $currentOffers = Promotion::withTrashed()
                    ->where('type', 'scratch card')
                    ->where('approval', '!=', 'Rejected')
                    ->where('vendor_id', $vendor->id)
                    ->whereBetween('created_at', [$periodStart, $periodEnd])
                    ->count();

                if ($currentOffers >= (int) $limit) {
                    $validator->errors()->add('scratch_card_limit', 'You have reached your scratch card upload limit.');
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
