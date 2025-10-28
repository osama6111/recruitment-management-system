<?php

namespace App\Http\Requests\Pages;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRejectionsRequest extends FormRequest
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
            'rejection_date' => ['required', 'date'], // ✅ مطلوب، يجب أن يكون تاريخًا صحيحًا
            'rejection_reason' => ['required', 'string', 'max:1000'], // ✅ مطلوب، يجب أن يكون نصًا وليس رقمًا
            'iban_number' => ['required', 'string', 'regex:/^[A-Z]{2}\d{2}[A-Z0-9]{1,30}$/'], // ✅ مطلوب، يجب أن يكون نصًا ويتبع تنسيق IBAN الصحيح
            'bank_name' => ['required', 'string', 'max:255'], // ✅ مطلوب، يجب أن يكون نصًا وليس رقمًا، والحد الأقصى 255 حرفًا
            'rejection_file' => 'required|file|mimes:pdf,jpg,png|max:2048', 

        ];
    }

    public function messages()
    {
        $currentLocale = app()->getLocale();
        $requiredText = ($currentLocale === 'ar') ? 'مطلوب' : 'Required';
    
        return [
            'rejection_date.required' => trans('pages/orders/labels.rejection_date') . ' ' . $requiredText,
            'rejection_date.date' => trans('pages/orders/labels.rejection_date') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون تاريخًا صالحًا' : 'must be a valid date'),
    
            'rejection_reason.required' => trans('pages/orders/labels.rejection_reason') . ' ' . $requiredText,
            'rejection_reason.string' => trans('pages/orders/labels.rejection_reason') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون نصًا' : 'must be a string'),
            'rejection_reason.max' => trans('pages/orders/labels.rejection_reason') . ' ' . ($currentLocale === 'ar' ? 'يجب ألا يتجاوز 1000 حرف' : 'must not exceed 1000 characters'),
    
            'iban_number.required' => trans('pages/orders/labels.iban_number') . ' ' . $requiredText,
            'iban_number.string' => trans('pages/orders/labels.iban_number') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون نصًا' : 'must be a string'),
            'iban_number.regex' => trans('pages/orders/labels.iban_number') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون رقم IBAN صحيحًا' : 'must be a valid IBAN format'),
    
            'bank_name.required' => trans('pages/orders/labels.bank_name') . ' ' . $requiredText,
            'bank_name.string' => trans('pages/orders/labels.bank_name') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون نصًا' : 'must be a string'),
            'bank_name.max' => trans('pages/orders/labels.bank_name') . ' ' . ($currentLocale === 'ar' ? 'يجب ألا يتجاوز 255 حرفًا' : 'must not exceed 255 characters'),
    
            // التحقق من مرفق الرفض (rejection_file)
            'rejection_file.required' => trans('pages/orders/labels.rejection_file') . ' ' . $requiredText,
            'rejection_file.file' => trans('pages/orders/labels.rejection_file') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون ملفًا صالحًا' : 'must be a valid file'),
            'rejection_file.mimes' => trans('pages/orders/labels.rejection_file') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون بصيغة PDF أو JPG أو PNG' : 'must be in PDF, JPG, or PNG format'),
            'rejection_file.max' => trans('pages/orders/labels.rejection_file') . ' ' . ($currentLocale === 'ar' ? 'يجب ألا يتجاوز 2MB' : 'must not exceed 2MB'),
        ];
    }
    

}
