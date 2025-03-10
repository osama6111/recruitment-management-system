<?php

namespace App\Http\Requests\pages;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrdersRequest extends FormRequest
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

            'client_id' => 'required',
            'order_qty.*' => 'required',
            'nationality.*' => 'required',
            'postion.*' => 'required',
            'salary.*' => 'required',
            'order_salary_total.*' => 'required',
            'order_price_total.*' => 'required',




        ];
    }

    public function messages()
    {
        return [
            
            'client_id.required' => trans('validation.required'),
            'order_qty.required' => trans('validation.required'),
            'nationality.required' => trans('validation.required'),
            'postion.required' => trans('validation.required'),
            'salary.required' => trans('validation.required'),
            'order_salary_total.required' => trans('validation.required'),
            'order_price_total.required' => trans('validation.required'),



        ];
    }
}
