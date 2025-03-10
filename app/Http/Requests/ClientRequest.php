<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClientRequest extends FormRequest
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
            "phone"=> [

                'required'
            ],
        ];
    }

    public function messages(): array
    {
        return [

            'name.required'=> ' اسم العميل مطلوب ',
            'name.string'=> ' اسم العميل يجب ان يكون نص ',
            'name.min'=> ' يجب ان يكون اسم العميل كحد ادني من 3 احرف ',
            'name.max'=> '  يجب ان يكون اسم العميل كحد اقصي من 100 حرف ',
            'phone.required'=> '  رقم هاتف العميل مطلوب ',
        ];
    }
}
