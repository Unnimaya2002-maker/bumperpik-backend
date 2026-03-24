<?php

namespace App\Http\Requests;

use App\Models\Campaign;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateCampaignRequest extends FormRequest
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
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg|max:30720',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'address' => 'required|string|max:255',
            'number_of_participant' => 'required|integer|min:1',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $vendor = auth('vendor')->user();
            $campaignId = $this->route('id');
            $campaign = Campaign::find($campaignId);

            if (!$vendor || !$vendor->activeSubscription || !$vendor->activeSubscription->subscription) {
                $validator->errors()->add('subscription', 'Active subscription not found. Please subscribe your account first.');
                return;
            }

            $activeSubscription = $vendor->activeSubscription;

            $periodStart = $activeSubscription->start_date;
            $periodEnd = $activeSubscription->end_date;

            $campaignStart = \Carbon\Carbon::parse($this->input('start_date'))->format('Y-m-d');
            $campaignEnd = \Carbon\Carbon::parse($this->input('end_date'))->format('Y-m-d');

            if ($campaignStart) {
                if ($campaignStart < $periodStart || $campaignStart > $periodEnd) {
                    $validator->errors()->add(
                        'start_date',
                        'Campaign start date must be within your active subscription period.'
                    );
                }
            }

            if ($campaignEnd) {
                if ($campaignEnd < $periodStart || $campaignEnd > $periodEnd) {
                    $validator->errors()->add(
                        'end_date',
                        'Campaign end date must be within your active subscription period.'
                    );
                }
            }

            if ($campaign->created_at) {

                $createdAt = \Carbon\Carbon::parse($campaign->created_at);
                $editableTill = $createdAt->copy()->addDays(3);

                if (now()->gt($editableTill)) {
                    $validator->errors()->add(
                        'campaign',
                        'This campaign is no longer editable. You can only edit within 3 days of creation.'
                    );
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
