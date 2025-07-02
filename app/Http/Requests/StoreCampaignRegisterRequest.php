<?php

namespace App\Http\Requests;

use App\Models\Campaign;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreCampaignRegisterRequest extends FormRequest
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
            'campaign_id' => [
                'required',
                Rule::exists('campaigns', 'id')->whereNull('deleted_at'),
            ],
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|regex:/^\+?[0-9]{10,15}$/',
        ];
    }

    protected function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $campaignId = $this->input('campaign_id');
            $campaign = Campaign::find($campaignId);

            if ($campaign) {
                $registeredCount = $campaign->registrations()->count();
                if ($registeredCount >= $campaign->number_of_participant) {
                    $validator->errors()->add('campaign_id', 'This campaign has reached its participant limit.');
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
