<?php

namespace App\Http\Requests;

use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateEventRequest extends FormRequest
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
        $eventId = $this->route('id');
        $event = Event::find($eventId);
        $createdAt = $event ? $event->created_at->toDateString() : now()->toDateString();

        return [
            'vendor_id' => 'required|exists:vendors,id',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg|max:30720',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'facebook_link' => 'nullable',
            'instagram_link' => 'nullable',
            'youtube_link' => 'nullable',
            'start_date' => 'required|date|after_or_equal:' . $createdAt,
            'start_time' => 'required|date_format:h:i A',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'end_time' => 'nullable|date_format:h:i A',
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
