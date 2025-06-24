<?php

namespace App\Http\Requests;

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
            'sub_category_id' => 'required|exists:categories,id',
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
            'media.*' => 'nullable|file|mimes:jpg,jpeg,png,mp4|max:51200',
            'delete_media_ids' => 'nullable|array',
            'delete_media_ids.*' => 'nullable|integer|exists:promotion_media,id',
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
}
