<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class ProductQuestionRequest extends FormRequest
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
            'emailFrom' => 'required|email',
            'phone' => 'required',
            'text' => 'required',
            'check' => 'required'
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Име',
            'emailFrom' => 'Email',
            'phone' => 'Телефон',
            'text' => 'Моля посочете вариация',
            'check' => 'Общи условия'
        ];
    }
}
