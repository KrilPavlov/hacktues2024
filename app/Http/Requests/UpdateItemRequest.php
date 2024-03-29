<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateItemRequest extends FormRequest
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
        $itemId = $this->product->id;
        return [
            'product_name' => 'required',
            'url' => 'required|regex:/^pr-/|unique:items,url,' . $itemId,
            'price' => 'required',
            'code' => 'required',
            'weight' => 'required',
            'quantity' => 'required',
            'category' => 'required'

        ];
    }

    public function messages(): array
    {
        return [
            'product_name.required' => 'Полето "Наименование на продукта" е празно.',
            'url.required' => 'Полето "URL" е празно.',
            'url.unique' => 'Посоченият URL вече се използва.',
            'url.regex' => 'Посоченият URL не е валиден. Трябва да започва с "pr-".',
            'price.required' => 'Полето "Цена" е празно.',
            'code.required' => 'Полето "Код на продукта" е празно.',
            'weight.required' => 'Полето "Тегло" е празно.',
            'quantity.required' => 'Полето  "Количество" е празно.',
            'category.required' => 'Полето  "Категория" е празно.',

        ];
    }
}
