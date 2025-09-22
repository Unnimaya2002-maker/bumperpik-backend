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
            'no_of_participants' => 'required|integer|min:1',
            'winner_price_1st' => 'required|integer|min:1',
            'winner_price_2nd' => 'required|numeric|min:1',
            'winner_price_3rd' => 'required|integer|min:1',
            'select_winner' => 'nullable|max:255',
            'start_date' => 'required|date',
            'end_date' => [
                'nullable',
                'date',
                'date_format:d-m-Y',
                function ($attribute, $value, $fail) use ($contestId) {
                    $contest = Promotion::find($contestId);
                    if ($contest && $value < $contest->created_at->toDateString()) {
                        $fail("The $attribute must be after or equal to the contest creation date (".$contest->created_at->format('Y-m-d').").");
                    }
                }
            ],
            'terms' => 'required|string',
            'media.*' => 'nullable|file|mimes:jpg,jpeg,png,mp4|max:30720',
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