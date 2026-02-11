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

            $eventId = $this->route('id');
            $event = Event::find($eventId);

            if (!$event) {
                $validator->errors()->add('event', 'Event not found.');
                return;
            }

            // Create new start datetime
            $startDateTime = \Carbon\Carbon::createFromFormat(
                'Y-m-d h:i A',
                $this->start_date . ' ' . $this->start_time
            );

            // New datetime must be future
            if ($startDateTime <= now()) {
                $validator->errors()->add(
                    'start_date',
                    'Start date and time must be in the future.'
                );
            }

            // Block editing if event already started
            if ($event->start_date && $event->start_time) {

                $existingStart = \Carbon\Carbon::parse(
                    $event->start_date . ' ' . $event->start_time
                );

                if ($existingStart <= now()) {
                    $validator->errors()->add(
                        'start_date',
                        'You cannot update an event that has already started.'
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
