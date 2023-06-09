<?php

namespace App\Http\Requests\Admin\Sliders;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSliderRequest extends FormRequest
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
            'text' => 'nullable|string|max:150',
            'button_text' => 'nullable|string|max:150',
            'url' => 'nullable|string',
            'image' => 'nullable|image',
            'image_mobile' => 'nullable|image',
            'image_alt_text' => 'nullable|string',
            'position' => 'required|integer'
        ];
    }
}
