<?php

namespace App\Http\Requests\pages;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientsRequest extends FormRequest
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

            'client_name' => 'required',
            'company' => 'required',
            'phone_number' => 'required',
            'field' => 'required',
            'VAT_number' => 'required',
            // 'CR_upoad' => 'required',


        ];
    }

    public function messages()
    {
        return [
            
            'client_name.required' => trans('validation.required'),
            'company.required' => trans('validation.required'),
            'phone_number.required' => trans('validation.required'),
            'field.required' => trans('validation.required'),
            'VAT_number.required' => trans('validation.required'),
            // 'CR_upoad.required' => trans('validation.required'),

        ];
    }
}
