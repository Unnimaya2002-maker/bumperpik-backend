<?php

namespace App\Http\Requests;

use App\Models\Report;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreReportRequest extends FormRequest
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
            'reportable_id' => 'required|integer',
            'reportable_type' => 'required|string|in:offer,contest,event,campaign', 
            'reason' => 'required|string|max:255',
            'details' => 'nullable|string',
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
        $type = $this->mapReportableType($this->reportable_type);
        $alreadyReported = Report::where('reportable_id', $this->reportable_id)
            ->where('reportable_type', $type)
            ->where('customer_id', auth('customer')->id())
            ->exists();

        if ($alreadyReported) {
            throw new HttpResponseException(
                response()->json([
                    'code'    => 409,
                    'message' => 'You have already reported this item.',
                ], 409)
            );
        }
    }

    private function mapReportableType(string $type): string
    {
        return match ($type) {
            'offer' => \App\Models\Promotion::class,
            'contest' => \App\Models\Promotion::class,
            'event' => \App\Models\Event::class,
            'campaign' => \App\Models\Campaign::class,
            default => $type,
        };
    }
}
