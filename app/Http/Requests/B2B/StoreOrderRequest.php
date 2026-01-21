<?php

namespace App\Http\Requests\B2B;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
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
        $rules = [
            'shipping_method' => 'required|integer',
            'first_name' => 'required|string',
            'surname' => 'required|string',
            'phone' => 'required|string',
            'email' => ['required', 'string', 'email:rfc,dns'],
            'privacy_policy_accept' => 'required|accepted'
        ];

        // If shipping requires address
        if ($this->shipping_method == 4 || $this->shipping_method == 1) {
            if (!$this->shipping_details) {
                $rules['shipping_country'] = 'required|integer|exists:countries,id';
                $rules['shipping_state'] = 'required|string';
                $rules['shipping_city'] = 'required|string';
                $rules['shipping_address'] = 'required|string';
                $rules['shipping_post_code'] = 'required|string';
            } else {
                $rules['shipping_details'] = 'required|integer';
            }
        }

        if ($this->invoice) {
            if (!$this->invoice_details) {
                $rules['invoice_company'] = 'required|string';
                $rules['invoice_uic'] = 'required|string';
                $rules['invoice_country'] = 'required|integer|exists:countries,id';
                $rules['invoice_city'] = 'required|string';
                $rules['invoice_address'] = 'required|string';
                $rules['invoice_post_code'] = 'required|string';
            } else {
                $rules['invoice_details'] = 'required|integer';
            }
        }

        $rules['payment'] = 'required';

        return $rules;
    }
}
