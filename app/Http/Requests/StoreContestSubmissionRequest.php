<?php

namespace App\Http\Requests;

use App\Models\Promotion;
use App\Models\PromotionRegistration;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreContestSubmissionRequest extends FormRequest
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
     */
    public function rules(): array
    {
        $promotion = Promotion::find($this->contest_id);

        $isRequired = $promotion && $promotion->is_required_file;

        return [
            'contest_id'   => 'required|exists:promotions,id',
            'text_content' => 'required|string|max:5000',

            // Only one required when is_required_file = 1
            'file_path' => [
                $isRequired ? 'nullable' : 'nullable',
                'file',
                'mimes:jpeg,png,jpg,mp4,pdf',
                'max:30720',
                // enforce: file_path required if file_url not given
                $isRequired ? 'required_without:file_url' : 'nullable',
            ],

            'file_url' => [
                $isRequired ? 'nullable' : 'nullable',
                'url',
                // enforce: file_url required if file_path not given
                $isRequired ? 'required_without:file_path' : 'nullable',
            ],
        ];
    }

    /**
     * Handle failed validation.
     */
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

    /**
     * Additional logic after validation passes.
     */
    protected function passedValidation()
    {
        $isRegistered = PromotionRegistration::where('promotion_id', $this->contest_id)
            ->where('customer_id', auth('customer')->id())
            ->exists();

        if (!$isRegistered) {
            throw new HttpResponseException(
                response()->json([
                    'code' => 403,
                    'message' => 'You must register for this contest before submitting.',
                ], 403)
            );
        }
    }
}