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
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $promotion = Promotion::find($this->contest_id);

        $fileRule = $promotion && $promotion->is_required_file
            ? 'required|file|mimes:jpeg,png,jpg,mp4,pdf|max:30720'
            : 'nullable|file|mimes:jpeg,png,jpg,mp4,pdf|max:30720';
        $urlRule = $promotion && $promotion->is_required_file
            ? 'required|url'
            : 'nullable|url';

        return [
            'contest_id'   => 'required|exists:promotions,id',
            'text_content' => 'required|string',
            'file_path'    => $fileRule,
            'file_url'    => $urlRule,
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
