<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FastOrderRequest extends FormRequest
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
            'id'                     => 'required|integer|exists:items,id',
            'name'                   => 'required|string|min:3',
            'phone'                  => ['required', 'regex:/^(?:\+359|0)\d{9}$/'],
            'email'                  => ['required', 'email:rfc,dns'],
            'address'                => 'required|string|min:5',
            'quantity'               => 'required|integer|min:1',
            'g-recaptcha-response'   => 'required|captcha',
        ];
    }

    public function messages()
    {
        return [
            'id.required'                    => 'Липсва идентификатор на продукта.',
            'id.integer'                     => 'Идентификаторът трябва да е число.',
            'id.exists'                       => 'Избраният продукт не съществува.',
            'name.required'                  => 'Моля, въведете вашето име.',
            'name.min'                        => 'Името трябва да е поне 3 символа.',
            'phone.required'                 => 'Моля, въведете телефонен номер.',
            'phone.regex'                    => 'Моля, въведете валиден български телефонен номер.',
            'email.required'                 => 'Моля, въведете имейл адрес.',
            'email.email'                    => 'Моля, въведете валиден имейл адрес с домейн, който приема поща (напр. gmail.com, а не gmail.con).',
            'address.required'               => 'Моля, въведете адрес за доставка.',
            'address.min'                    => 'Адресът трябва да е поне 5 символа.',
            'quantity.required'              => 'Моля, въведете количество.',
            'quantity.integer'               => 'Количество трябва да е число.',
            'quantity.min'                   => 'Минималното количество е 1.',
            'g-recaptcha-response.required'  => 'Моля, потвърдете, че не сте робот.',
            'g-recaptcha-response.captcha'   => 'Грешна reCAPTCHA проверка.',
        ];
    }
}
