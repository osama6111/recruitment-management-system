<?php

namespace App\Http\Requests\pages;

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

            'order_id' => [ 'required' ],
            'date_day' => [ 'required' ],
            'time_day' => [ 'required' ],
            'location_id' => [ 'required' ],
            'interview_type' => [ 'required' ],
            // 'worker_id.*' => [ 'required' ],
            // 'worker_id.*' => ['required_if:order_id']

            
        ];
    }
}
