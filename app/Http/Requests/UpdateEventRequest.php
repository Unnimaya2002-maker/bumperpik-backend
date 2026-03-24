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
        return [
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

            $vendor = auth('vendor')->user();
            $eventId = $this->route('id');
            $event = Event::find($eventId);

            if (!$vendor || !$vendor->activeSubscription || !$vendor->activeSubscription->subscription) {
                $validator->errors()->add('subscription', 'Active subscription not found. Please subscribe your account first.');
                return;
            }

            if (!$event) {
                $validator->errors()->add('event', 'Event not found.');
                return;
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

            $activeSubscription = $vendor->activeSubscription;

            $periodStart = $activeSubscription->start_date;
            $periodEnd = $activeSubscription->end_date;

            $subscriptionStart = \Carbon\Carbon::parse($periodStart);
            $subscriptionEnd = \Carbon\Carbon::parse($periodEnd);

            $eventStartDate = $this->input('start_date');
            $eventEndDate = $this->input('end_date');
            $eventStartTime = $this->input('start_time');

            // New datetime must be future
            if ($eventStartDate && $eventStartTime) {

                $startDateTime = \Carbon\Carbon::parse($eventStartDate . ' ' . $eventStartTime);

                if ($startDateTime->lte(now())) {
                    $validator->errors()->add(
                        'start_date',
                        'Start date and time must be in the future.'
                    );
                }
            }

            if ($eventStartDate) {
                $eventStart = \Carbon\Carbon::parse($eventStartDate);

                if ($eventStart->lt($subscriptionStart) || $eventStart->gt($subscriptionEnd)) {
                    $validator->errors()->add(
                        'start_date',
                        'Event start date must be within your active subscription period.'
                    );
                }
            }

            if ($eventEndDate) {
                $eventEnd = \Carbon\Carbon::parse($eventEndDate);

                if ($eventEnd->lt($subscriptionStart) || $eventEnd->gt($subscriptionEnd)) {
                    $validator->errors()->add(
                        'end_date',
                        'Event end date must be within your active subscription period.'
                    );
                }
            }

            if ($event->created_at) {

                $createdAt = \Carbon\Carbon::parse($event->created_at);
                $editableTill = $createdAt->copy()->addDays(3);

                if (now()->gt($editableTill)) {
                    $validator->errors()->add(
                        'event',
                        'This event is no longer editable. You can only edit within 3 days of creation.'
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
