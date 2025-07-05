<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Auth\Access\AuthorizationException;
/**
 * Class VendorSelectAdsSubscriptionRequest
 * @package App\Http\Requests
 *
 * This request is used to validate the selection of an ads subscription by a vendor.
 */


class VendorSelectAdsSubscriptionRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'ads_subscription_id' => 'required|integer|exists:ads_packages,id',
            'payment_transaction_id' => 'required|string',
        ];
    }
}
