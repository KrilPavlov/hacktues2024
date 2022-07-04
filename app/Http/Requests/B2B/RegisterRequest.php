<?php

namespace App\Http\Requests\B2B;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
            'name' => 'required|string|max:150',
            'surname' => 'required|string|max:150',
            'phone' => 'required|string|max:90',
            'mail' => 'required|string|email|unique:users,email|max:150',
            'company' => 'required|string|max:150',
            'vat' => 'required|string|max:150'
        ];
    }
}
