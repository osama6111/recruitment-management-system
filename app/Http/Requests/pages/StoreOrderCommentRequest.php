<?php

namespace App\Http\Requests\Pages;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderCommentRequest extends FormRequest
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
            'comment' => ['required', 'string', 'max:1000'], // ✅ مطلوب، نص، الحد الأقصى 1000 حرف
        ];
        
    }
    public function messages()
    {
        $currentLocale = app()->getLocale();
        $requiredText = ($currentLocale === 'ar') ? 'مطلوب' : 'Required';

        return [

            'comment.required' => trans('pages/orders/labels.comment') . ' ' . $requiredText,
            'comment.string' => trans('pages/orders/labels.comment') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون نصًا' : 'must be a string'),
            'comment.max' => trans('pages/orders/labels.comment') . ' ' . ($currentLocale === 'ar' ? 'يجب ألا يتجاوز 1000 حرف' : 'must not exceed 1000 characters'),
        ];
}

}
