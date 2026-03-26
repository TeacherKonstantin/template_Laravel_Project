<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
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
        'name'       => 'required|string|min:3',
        'group'      => 'required|string',
        'email'      => 'required|email',
        'age'        => 'required|integer|min:16|max:100',
        'specialty'  => 'required|string',
        'gpa'        => 'required|numeric|min:0|max:5'
        ];
    }
    public function messages()
    {
        return [
            'name.required' => 'U have to inter your Name and Secon_dName',
            'age.min' => 'U must be over 15 years'
        ];
    }
}
