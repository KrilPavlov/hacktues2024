<?php

namespace App\Http\Requests\Checkout;

use Illuminate\Foundation\Http\FormRequest;

class StoreCheckoutRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'first_name' => 'required',
            'surname' => 'required',
            'phone' => 'required',
            'mail' => ['required', 'email:rfc,dns'],
            'privacy_policy_accept' => 'required',
            'shipping-method' => 'required',
            'payment' => 'required',
            'address' => 'required'
        ];
    }
}
