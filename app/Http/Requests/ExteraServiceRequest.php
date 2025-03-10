<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExteraServiceRequest extends FormRequest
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
                'required'
            ],
            "price"=> [

                'required'
            ],

        ];
    }

    
    public function messages(): array
    {
        return [

            'name.required'=> ' اسم الخدمة مطلوب ',
            'expense_category_id.required'=> ' اسم الخدمة مطلوب ',
            'price.required'=> ' قيمة المبلغ مطلوبة ',

        ];
    }
}
