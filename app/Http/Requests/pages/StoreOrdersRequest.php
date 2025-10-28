<?php

namespace App\Http\Requests\Pages;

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
            'client_nationality' => 'required',
            'order_transfer_file' => 'required',
            'order_salary_total.*' => 'required',
            'order_qty' => ['required', 'array'], // يجب أن يكون موجودًا كمصفوفة
            'order_qty.*' => ['required', 'integer', 'min:1'], // كل عنصر يجب أن يكون عددًا صحيحًا وأكبر من 0
            'nationalities' => ['required_with:order_qty', 'array'],
            'nationalities.*' => ['required', 'string'],
            'postions' => ['required_with:order_qty', 'array'],
            'postions.*' => ['required', 'string'],
            'salary' => ['required_with:order_qty', 'array'],
            'salary.*' => ['required', 'numeric', 'min:0'], // يجب أن يكون رقمًا
            'order_price_total' => ['required_with:order_qty', 'array'],
            'order_price_total.*' => ['required', 'numeric', 'min:0'], // يجب أن يكون رقمًا

        ];
    }

    public function messages()
{
    $currentLocale = app()->getLocale();
    $requiredText = ($currentLocale === 'ar') ? 'مطلوب' : 'Required';

    return [
        'client_id.required' => trans('pages/orders/labels.client_id') . ' ' . $requiredText,
        'order_transfer_file.required' => trans('pages/orders/labels.order_transfer_file') . ' ' . $requiredText,
        'client_nationality.required' => trans('pages/orders/labels.client_nationality') . ' ' . $requiredText,

        'order_salary_total.*.required' => trans('pages/orders/labels.order_salary_total') . ' ' . $requiredText,

        'order_qty.required' => trans('pages/orders/labels.order_qty') . ' ' . $requiredText,
        'order_qty.array' => trans('pages/orders/labels.order_qty') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون مصفوفة' : 'must be an array'),
        'order_qty.*.required' => trans('pages/orders/labels.order_qty') . ' ' . $requiredText . ' For Any Item  ' ,
        'order_qty.*.integer' => trans('pages/orders/labels.order_qty') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون رقمًا' : 'must be an integer'),
        'order_qty.*.min' => trans('pages/orders/labels.order_qty') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون 1 أو أكثر' : 'must be at least 1'),

        'nationalities.required_with' => trans('pages/orders/labels.nationality') . ' ' . $requiredText . "Upon specifying the quantity"







,
        'nationalities.*.required' => trans('pages/orders/labels.nationality') . ' ' . $requiredText . ' For Any Item ',

        'postions.required_with' => trans('pages/orders/labels.postion') . ' ' . $requiredText . "Upon specifying the quantity"







,
        'postions.*.required' => trans('pages/orders/labels.postion') . ' ' . $requiredText . ' For Any Item ',

        'salary.required_with' => trans('pages/orders/labels.salary') . ' ' . $requiredText . "Upon specifying the quantity"







,
        'salary.*.required' => trans('pages/orders/labels.salary') . ' ' . $requiredText . ' For Any Item ',
        'salary.*.numeric' => trans('pages/orders/labels.salary') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون رقمًا' : 'must be a number'),
        'salary.*.min' => trans('pages/orders/labels.salary') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون 0 أو أكثر' : 'must be at least 0'),

        'order_price_total.required_with' => trans('pages/orders/labels.order_price_total') . ' ' . $requiredText . "Upon specifying the quantity"







,
        'order_price_total.*.required' => trans('pages/orders/labels.order_price_total') . ' ' . $requiredText . ' For Any Item ',
        'order_price_total.*.numeric' => trans('pages/orders/labels.order_price_total') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون رقمًا' : 'must be a number'),
        'order_price_total.*.min' => trans('pages/orders/labels.order_price_total') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون 0 أو أكثر' : 'must be at least 0'),
    
    ];
}


    


}
