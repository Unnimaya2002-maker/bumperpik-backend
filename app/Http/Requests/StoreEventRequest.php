<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreEventRequest extends FormRequest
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
            'banner_image' => 'required|image|mimes:jpeg,png,jpg|max:30720',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string|max:255',
            'city' => 'nullable|string|max:255',
            'facebook_link' => 'nullable',
            'instagram_link' => 'nullable',
            'youtube_link' => 'nullable',
            'start_date' => 'required|date',
            'start_time' => 'required|date_format:h:i A',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'end_time' => 'nullable|date_format:h:i A',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {

            $startDate = $this->start_date;
            $startTime = $this->start_time;

            if ($startDate && $startTime) {

                $startDateTime = \Carbon\Carbon::createFromFormat(
                    'Y-m-d h:i A',
                    $startDate . ' ' . $startTime
                );

                if ($startDateTime <= now()) {
                    $validator->errors()->add(
                        'start_date',
                        'Start date and time must be in the future.'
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
