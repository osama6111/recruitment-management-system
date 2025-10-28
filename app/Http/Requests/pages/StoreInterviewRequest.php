<?php

namespace App\Http\Requests\Pages;

use Illuminate\Foundation\Http\FormRequest;

class StoreInterviewRequest extends FormRequest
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
            'order_id' => ['required'],
            'date_day' => ['required', 'date'], // ✅ مطلوب، ويجب أن يكون تاريخًا صالحًا
            'time_day' => ['required', 'date_format:H:i'], // ✅ مطلوب، ويجب أن يكون بصيغة الوقت الصحيحة (HH:MM)
            'location' => ['required', 'string', 'max:255'], // ✅ مطلوب، ويجب أن يكون نصًا مع حد أقصى 255 حرفًا
            'interview_type' => ['required', 'string', 'max:255'], // ✅ مطلوب، ويجب أن يكون نصًا مع حد أقصى 255 حرفًا
            'worker_id' => ['required', 'array', 'min:1'], // ✅ مطلوب، ويجب أن يحتوي على مصفوفة بها عنصر واحد على الأقل
            'worker_id.*' => ['required', 'integer', 'exists:workers,id'], // ✅ يجب أن يكون كل عنصر رقمًا صحيحًا موجودًا في جدول العمال
        ];
        
    }
    public function messages()
    {
        $currentLocale = app()->getLocale();
        $requiredText = ($currentLocale === 'ar') ? 'مطلوب' : 'Required';
    
        return [
            'order_id.required' => trans('pages/interviews/labels.order_id') . ' ' . $requiredText,
            
            'date_day.required' => trans('pages/interviews/labels.date_day') . ' ' . $requiredText,
            'date_day.date' => trans('pages/interviews/labels.date_day') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون تاريخًا صحيحًا' : 'must be a valid date'),
    
            'time_day.required' => trans('pages/interviews/labels.time_day') . ' ' . $requiredText,
            'time_day.date_format' => trans('pages/interviews/labels.time_day') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون بتنسيق HH:MM' : 'must be in HH:MM format'),
    
            'location.required' => trans('pages/interviews/labels.location_id') . ' ' . $requiredText,
            'location.string' => trans('pages/interviews/labels.location_id') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون نصًا' : 'must be a string'),
            'location.max' => trans('pages/interviews/labels.location_id') . ' ' . ($currentLocale === 'ar' ? 'يجب ألا يتجاوز 255 حرفًا' : 'must not exceed 255 characters'),
    
            'interview_type.required' => trans('pages/interviews/labels.interview_type') . ' ' . $requiredText,
            'interview_type.string' => trans('pages/interviews/labels.interview_type') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون نصًا' : 'must be a string'),
            'interview_type.max' => trans('pages/interviews/labels.interview_type') . ' ' . ($currentLocale === 'ar' ? 'يجب ألا يتجاوز 255 حرفًا' : 'must not exceed 255 characters'),
    
            'worker_id.required' => trans('pages/workers/labels.worker_name') . ' ' . $requiredText,
            'worker_id.array' => trans('pages/workers/labels.worker_name') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون مصفوفة' : 'must be an array'),
            'worker_id.min' => trans('pages/workers/labels.worker_name') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يحتوي على عامل واحد على الأقل' : 'must have at least one worker'),
    
            'worker_id.*.required' => trans('pages/workers/labels.worker_name') . ' ' . $requiredText,
            'worker_id.*.integer' => trans('pages/workers/labels.worker_name') . ' ' . ($currentLocale === 'ar' ? 'يجب أن يكون رقمًا صحيحًا' : 'must be an integer'),
            'worker_id.*.exists' => trans('pages/workers/labels.worker_name') . ' ' . ($currentLocale === 'ar' ? 'العامل غير موجود في النظام' : 'worker does not exist in the system'),
        ];
    }
    
    
}
