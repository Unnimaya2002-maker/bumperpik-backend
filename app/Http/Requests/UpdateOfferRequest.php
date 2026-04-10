<?php

namespace App\Http\Requests;

use App\Models\Promotion;
use Illuminate\Support\Arr;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateOfferRequest extends FormRequest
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
            'sub_category_id' => 'nullable|exists:categories,id',
            'offer_template' => 'nullable|string',
            'image_appearance' => 'nullable|string',
            'heading' => 'nullable|string',
            'subheading' => 'nullable|string',
            'discount' => 'nullable|string',
            'brand_name' => 'nullable|string',
            'brand_logo' => 'nullable|file|mimes:jpg,jpeg,png|max:30720',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'terms' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'quantity' => 'nullable|integer',
            'is_unlimited' => 'nullable|boolean',
            'media.*' => 'nullable|file|mimes:jpg,jpeg,png,mp4|max:30720',
            'delete_media_ids' => 'nullable|array',
            'delete_media_ids.*' => 'nullable|integer|exists:promotion_media,id',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $vendor = auth('vendor')->user();
            $offerId = $this->route('id');
            $offer = Promotion::find($offerId);

            if (!$vendor || !$vendor->activeSubscription || !$vendor->activeSubscription->subscription) {
                $validator->errors()->add('subscription', 'Active subscription not found. Please subscribe your account first.');
                return;
            }

            $activeSubscription = $vendor->activeSubscription;
            $features = $vendor->activeSubscription->subscription->features ?? [];

            $limit = collect($features)->firstWhere('id', 6)->pivot['value'] ?? null;

            $periodStart = $activeSubscription->start_date;
            $periodEnd = $activeSubscription->end_date;

            if ($limit !== null && $limit !== 'Unlimited') {
                $currentOffers = Promotion::withTrashed()
                    ->where('type', 'offer')
                    ->where('approval', '!=', 'Rejected')
                    ->where('vendor_id', $vendor->id)
                    ->whereBetween('created_at', [$periodStart, $periodEnd])
                    ->count();

                if ($currentOffers >= (int) $limit) {
                    $validator->errors()->add('offer_limit', 'You have reached your offer upload limit.');
                }
            }

            $offerStart = \Carbon\Carbon::parse($this->input('start_date'))->format('Y-m-d');
            $offerEnd = \Carbon\Carbon::parse($this->input('end_date'))->format('Y-m-d');

            if ($offerStart) {
                if ($offerStart < $periodStart || $offerStart > $periodEnd) {
                    $validator->errors()->add(
                        'start_date',
                        'Offer start date must be within your active subscription period.'
                    );
                }
            }

            if ($offerEnd) {
                if ($offerEnd < $periodStart || $offerEnd > $periodEnd) {
                    $validator->errors()->add(
                        'end_date',
                        'Offer end date must be within your active subscription period.'
                    );
                }
            }

            // $isUnlimited = $this->input('is_unlimited');
            // $quantity = $this->input('quantity');

            // if (in_array($isUnlimited, [false, null, 0]) && (is_null($quantity) || $quantity <= 0)) {
            //     $validator->errors()->add('quantity', 'Quantity must be greater than 0.');
            // }

            $files = Arr::wrap($this->file('media'));
            foreach ($files as $i => $file) {
                if ($file && !$file->isValid()) {
                    $code = $file->getError();
                    $map = [
                        UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize (' . ini_get('upload_max_filesize') . ').',
                        UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE set in the form.',
                        UPLOAD_ERR_PARTIAL => 'File was only partially uploaded (network issue).',
                        UPLOAD_ERR_NO_FILE => 'No file was uploaded.',
                        UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder on server.',
                        UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk (permissions).',
                        UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the upload.',
                    ];
                    $msg = $map[$code] ?? ('Unknown upload error (code ' . $code . ').');

                    $validator->errors()->add("media.$i", $msg);
                }
            }

            if ($offer->created_at) {

                $createdAt = \Carbon\Carbon::parse($offer->created_at);
                $editableTill = $createdAt->copy()->addDays(3);

                if (now()->gt($editableTill)) {
                    $validator->errors()->add(
                        'offer',
                        'This offer is no longer editable. You can only edit within 3 days of creation.'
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
