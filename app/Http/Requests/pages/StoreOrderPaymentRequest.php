<?php

namespace App\Http\Requests\pages;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderPaymentRequest extends FormRequest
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


            'price' => [
                'required', 'lte:Remaining', 'not_in:0'
            ],
            'pay_type' => [
                'required'
            ],
            

        ];
    }

    // public function messages()
    // {
    //     // return [
            
    //     //     'price.required' => trans('validation.required'),
    //     //     'pay_type.required' => trans('validation.required'),
    //     //     'comperPayed.required' => trans('validation.required'),
    //     //     'comperPayed.lte' => trans('validation.lte'),


    //     // ];
    // }
}
