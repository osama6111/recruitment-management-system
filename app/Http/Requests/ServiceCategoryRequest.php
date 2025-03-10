<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            
            "name" => 
            [
                'required', 'string', 'min:3', 'max:100'
            ],
        ];
    }

    public function messages(): array
    {
        return [

            'name.required'=> ' اسم القسم مطلوب ',
            'name.string'=> ' اسم القسم يجب ان يكون نص ',
            'name.min'=> ' يجب ان يكون اسم القسم كحد ادني من 3 احرف ',
            'name.max'=> '  يجب ان يكون اسم القسم كحد اقصي من 100 حرف ',

        ];
    }
}
