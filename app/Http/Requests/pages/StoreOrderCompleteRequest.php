<?php

namespace App\Http\Requests\Pages;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderCompleteRequest extends FormRequest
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
            'completion_date' => ['required', 'date'], // ✅ مطلوب، يجب أن يكون تاريخًا صحيحًا
            'total_paid' => ['required', 'numeric', 'min:0'], // ✅ مطلوب، يجب أن يكون رقمًا ولا يمكن أن يكون سالبًا
        ];
        
    }

    public function messages()
{
    $currentLocale = app()->getLocale();
    $requiredText = ($currentLocale === 'ar') ? 'مطلوب' : 'Required';

    return [

        'completion_date.required' => trans('pages/orders/labels.completion_date') . ' ' . $requiredText,
        'completion_date.date' => trans('pages/orders/labels.completion_date') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون تاريخًا صالحًا' : 'must be a valid date'),

        'total_paid.required' => trans('pages/orders/labels.total_paid') . ' ' . $requiredText,
        'total_paid.numeric' => trans('pages/orders/labels.total_paid') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون رقمًا' : 'must be a number'),
        'total_paid.min' => trans('pages/orders/labels.total_paid') . ' ' . ($currentLocale === 'ar' ? 'يجب ألا يكون رقمًا سالبًا' : 'must not be a negative number'),
    ];
}

}
