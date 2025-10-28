<?php

namespace App\Http\Requests\Pages;

use Illuminate\Foundation\Http\FormRequest;

class StoreRatingsRequest extends FormRequest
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
            'rating_status' => 'required',
        ];
    }

    public function messages(): array
{
    $currentLocale = app()->getLocale();
    $requiredText = ($currentLocale === 'ar') ? 'مطلوب' : 'Required';

    // . $requiredText,
    return [
        'rating_status.required' => trans('pages/ratings/labels.rating_status') . ' ' . $requiredText,
    ];
}

    
}
