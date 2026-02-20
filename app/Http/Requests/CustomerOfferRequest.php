<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class CustomerOfferRequest extends FormRequest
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
            'category_id' => 'nullable|array',
            'category_id.*' => 'exists:categories,id',
            'sub_category_id' => 'nullable|exists:categories,id',
            'sort_by' => 'nullable|in:1,2,3,4',
            'distance_filter' => 'nullable|numeric',
            'search' => 'nullable|string',
        ];
    }

    protected function prepareForValidation()
    {
        if ($this->has('category_id')) {
            $filtered = array_filter((array) $this->category_id, function ($value) {
                return $value != 0;
            });

            $this->merge([
                'category_id' => $filtered ?: null
            ]);
        }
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
