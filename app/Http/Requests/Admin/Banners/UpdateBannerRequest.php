<?php

namespace App\Http\Requests\Admin\Banners;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBannerRequest extends FormRequest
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
            'link' => 'nullable|string',
            'target' => 'required|string|in:_self,_blank',
            'image' => 'nullable|image',
            'image_mobile' => 'nullable|image',
            'position' => 'required|integer'
        ];
    }
}
