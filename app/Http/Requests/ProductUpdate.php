<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductUpdate extends FormRequest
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
        $item = $this->route('item');
        return [
            'url' => 'required|unique' . $item,
            'status' => 'required',
            'manufacturer' => 'required',
            'product_name' => 'required|string|max:50',
            'quantity' => 'required|numeric',
            'price' => 'required',
            'weight' => 'required',
            'categories' => 'requred',
            'code' => 'required'
        ];
    }
    public function messages()
    {
        return [
            'url.required' => 'Полето "URL" е празно.',
            'url.unique' => 'Този URL вече съществува.',
            'status.required' => 'Не сте посочили статус.',
            'manufacturer.required' => 'Не сте посочили производител',
            'product_name.required' => 'Полето "Име на продукта" е празно.',
            'product_name.max' => 'Полето "Име на продукта" трябва да бъде максимум 50 символа.',
            'quantity.required' => 'Полето "Количество" е задължително.',
            'quantity.numeric' => 'Полето "Количество" трябва да бъде числово.',
            'price.required' => 'Полето "Цена" е задължително.',
            'weight.required' => 'Полето "Тегло" е задължително.',
            'categories.required' => 'Трябва да посочите поне една категория.',
            'code.required' => 'Полето "Код на продукта" е задължителен.'
        ];
    }
}
