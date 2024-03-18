<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdminUserRequest extends FormRequest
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
            'email' => 'required|string|email|max:150|unique:users,email,' . $this->route('admin'),
            'password' => 'nullable|string|min:3|confirmed'
        ];
    }
}
