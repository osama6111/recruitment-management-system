<?php

namespace App\Http\Requests\Pages;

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
            'price' => ['required', 'lte:Remaining', 'not_in:0'], // ✅ مطلوب، لا يمكن أن يكون صفرًا، يجب أن يكون أقل من أو يساوي `Remaining`
            'pay_type' => ['required'], // ✅ مطلوب
            'payment_receipt_file' => ['required', 'file', 'mimes:pdf,jpg,png', 'max:2048'], // ✅ مطلوب، فقط PDF, JPG, PNG، الحد 2MB
        ];
        
    }

    public function messages()
    {
        $currentLocale = app()->getLocale();
        $requiredText = ($currentLocale === 'ar') ? 'مطلوب' : 'Required';
    
        return [
            'price.required' => trans('pages/orderpayment/labels.price') . ' ' . $requiredText,
            'price.lte' => trans('pages/orderpayment/labels.price') . ' ' . ($currentLocale === 'ar' ? 'يجب ألا يتجاوز المبلغ المتبقي' : 'must not exceed the remaining amount'),
            'price.not_in' => trans('pages/orderpayment/labels.price') . ' ' . ($currentLocale === 'ar' ? 'يجب ألا يكون 0' : 'must not be 0'),
    
            'pay_type.required' => trans('pages/orderpayment/labels.pay_type') . ' ' . $requiredText,
    
            'payment_receipt_file.required' => trans('pages/orderpayment/labels.payment_receipt_file') . ' ' . $requiredText,
            'payment_receipt_file.file' => trans('pages/orderpayment/labels.payment_receipt_file') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون ملفًا' : 'must be a file'),
            'payment_receipt_file.mimes' => trans('pages/orderpayment/labels.payment_receipt_file') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون بصيغة PDF أو JPG أو PNG' : 'must be in PDF, JPG, or PNG format'),
            'payment_receipt_file.max' => trans('pages/orderpayment/labels.payment_receipt_file') . ' ' . ($currentLocale === 'ar' ? 'يجب ألا يتجاوز 2 ميجابايت' : 'must not exceed 2MB'),
        ];
    }
    
}
