<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class serviceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function rules(): array
    {
        return [

            "service_category_id" => 
            [
                'required'
            ],
            "name" => 
            [
                'required', 'string', 'min:3', 'max:100'
            ],
            "price" => 
            [
                'required'
            ],
        ];
    }

    public function messages(): array
    {
        return [

            'service_category_id.required'=> ' اسم القسم مطلوب ',
            'name.required'=> ' اسم الخدمة مطلوب ',
            'name.string'=> ' اسم الخدمة يجب ان يكون نص ',
            'name.min'=> ' يجب ان يكون اسم الخدمة كحد ادني من 3 احرف ',
            'name.max'=> '  يجب ان يكون اسم الخدمة كحد اقصي من 100 حرف ',

        ];
    }
}
