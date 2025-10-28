<?php

namespace App\Http\Requests\Pages;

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
         $rules = [
             'client_name' => 'required|string|max:255',
             'phone_number' => 'required|string|max:20',
             'VAT_number' => 'required|string|max:50',
             'company' => 'required|string',
             'field' => 'required|string',
         ];
     
         if ($this->isMethod('post')) { // عند الإنشاء (`store`)
             $rules['CR_upoad'] = 'required|file|mimes:pdf,jpg,png|max:2048';
         } elseif ($this->isMethod('put') || $this->isMethod('patch')) { // عند التعديل (`update`)
             $rules['CR_upoad'] = 'nullable|file|mimes:pdf,jpg,png|max:2048';
         }
     
         return $rules;
     }
     


    public function messages()
    {
        $currentLocale = app()->getLocale();
        $requiredText = ($currentLocale === 'ar') ? 'مطلوب' : 'Required';
    
        return [
            // 'client_name.required' => trans('pages/clients/labels.client_name') . ' ' . $requiredText,
            // 'client_name.string' => trans('pages/clients/labels.client_name') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون نصًا' : 'must be a string'),
            'client_name.max' => trans('pages/clients/labels.client_name') . ' ' . ($currentLocale === 'ar' ? 'يجب ألا يتجاوز 255 حرفًا' : 'must not exceed 255 characters'),
    
            'client_name.required' => __('validation.required', ['attribute' => trans('pages/clients/labels.client_name')]),

            'client_name.string' => __('validation.string', ['attribute' => trans('pages/clients/labels.client_name')]),

            // 'rating_status.required' => __('validation.required', ['attribute' => trans('fields.rating_status')]),

            'phone_number.required' => trans('pages/clients/labels.phone_number') . ' ' . $requiredText,
            'phone_number.string' => trans('pages/clients/labels.phone_number') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون نصًا' : 'must be a string'),
            'phone_number.max' => trans('pages/clients/labels.phone_number') . ' ' . ($currentLocale === 'ar' ? 'يجب ألا يتجاوز 20 حرفًا' : 'must not exceed 20 characters'),
    
            'VAT_number.required' => trans('pages/clients/labels.VAT_number') . ' ' . $requiredText,
            'VAT_number.string' => trans('pages/clients/labels.VAT_number') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون نصًا' : 'must be a string'),
            'VAT_number.max' => trans('pages/clients/labels.VAT_number') . ' ' . ($currentLocale === 'ar' ? 'يجب ألا يتجاوز 50 حرفًا' : 'must not exceed 50 characters'),
    
            'company.required' => trans('pages/clients/labels.company') . ' ' . $requiredText,
            'company.string' => trans('pages/clients/labels.company') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون نصًا' : 'must be a string'),
    
            'field.required' => trans('pages/clients/labels.field') . ' ' . $requiredText,
            'field.string' => trans('pages/clients/labels.field') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون نصًا' : 'must be a string'),
    
            'CR_upoad.required' => trans('pages/clients/labels.CR_upoad') . ' ' . $requiredText,
            'CR_upoad.file' => trans('pages/clients/labels.CR_upoad') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون ملفًا' : 'must be a file'),
            'CR_upoad.mimes' => trans('pages/clients/labels.CR_upoad') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون بصيغة PDF أو JPG أو PNG' : 'must be in PDF, JPG, or PNG format'),
            'CR_upoad.max' => trans('pages/clients/labels.CR_upoad') . ' ' . ($currentLocale === 'ar' ? 'يجب ألا يتجاوز 2 ميجابايت' : 'must not exceed 2MB'),
        ];
    }
    
    public function attributes()
{
    return [
        'client_name' => trans('pages/clients/labels.client_name'),
    ];
}
}
