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
            'name' => 'required',
            'surname' => 'required',
            'phone' => 'required',
            'mail' => 'required',
            'state' => 'required',
            'city' => 'required',
            'address' => 'required',
            'post_code' => 'required',
            'invoice' => 'required',
            'invoice_company' => 'required',
            'invoice_uic' => 'required',
            'invoice_state' => 'required',
            'invoice_city' => 'required',
            'invoice_address' => 'required',
            'invoice_post_code' => 'required',
            'payment' => 'required',
            'text' => 'required',
            'privacy_policy_accept' => 'required',
        ];
    }
}
