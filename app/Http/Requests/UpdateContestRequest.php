<?php

namespace App\Http\Requests;

use App\Models\Promotion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateContestRequest extends FormRequest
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
        $contestId = $this->route('id');

        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'no_of_participants' => 'required_if:is_unlimited,0|integer|min:1',
            'is_unlimited' => 'required|boolean',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'terms' => 'nullable|string',
            'is_required_file' => 'required|boolean',
            'media.*' => 'nullable|file|mimes:jpg,jpeg,png,mp4|max:30720',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $vendor = auth('vendor')->user();
            $contestId = $this->route('id');
            $contest = Promotion::find($contestId);

            if (!$vendor || !$vendor->activeSubscription || !$vendor->activeSubscription->subscription) {
                $validator->errors()->add('subscription', 'Active subscription not found. Please subscribe your account first.');
                return;
            }

            $activeSubscription = $vendor->activeSubscription;
            $features = $vendor->activeSubscription->subscription->features ?? [];

            $limit = collect($features)->firstWhere('id', 9)->pivot['value'] ?? null;

            $periodStart = $activeSubscription->start_date;
            $periodEnd = $activeSubscription->end_date;

            if ($limit !== null && $limit !== 'Unlimited') {
                $currentContests = Promotion::withTrashed()
                    ->where('type', 'contest')
                    ->where('approval', '!=', 'Rejected')
                    ->where('vendor_id', $vendor->id)
                    ->whereBetween('created_at', [$periodStart, $periodEnd])
                    ->count();

                if ($currentContests >= (int) $limit) {
                    $validator->errors()->add('contest_limit', 'You have reached your contest upload limit.');
                }
            }

            $contestStart = \Carbon\Carbon::parse($this->input('start_date'))->format('Y-m-d');
            $contestEnd = \Carbon\Carbon::parse($this->input('end_date'))->format('Y-m-d');

            if ($contestStart) {
                if ($contestStart < $periodStart || $contestStart > $periodEnd) {
                    $validator->errors()->add(
                        'start_date',
                        'Contest start date must be within your active subscription period.'
                    );
                }
            }

            if ($contestEnd) {
                if ($contestEnd < $periodStart || $contestEnd > $periodEnd) {
                    $validator->errors()->add(
                        'end_date',
                        'Contest end date must be within your active subscription period.'
                    );
                }
            }

            if ($contest->created_at) {

                $createdAt = \Carbon\Carbon::parse($contest->created_at);
                $editableTill = $createdAt->copy()->addDays(3);

                if (now()->gt($editableTill)) {
                    $validator->errors()->add(
                        'contest',
                        'This contest is no longer editable. You can only edit within 3 days of creation.'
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
