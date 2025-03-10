<?php

namespace App\Http\Requests\pages;

use Illuminate\Foundation\Http\FormRequest;

class StoreWorkersRequest extends FormRequest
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

            'worker_name' => 'required',
            'phone_number' => 'required',
            'dop' => 'required',
            'gender_id' => 'required',
            'nationality' => 'required',
            'postion' => 'required',
            'number_of_transfer' => 'required',
            'location' => 'required',
            'current_salary' => 'required',
            'asking_sallary' => 'required',
            'accommodation' => 'required',
            'IBAN' => 'required',
            'ads_gate_id' => 'required',
            'outsource_reference' => 'required',
        ];
    }

    public function messages()
    {
        return [
            
            // __('pages.workers.labels.worker_name') . ' مطلوب.',
            // {{  trans('pages/interviews/labels.date_day') }}
            'worker_name.required' =>  trans('pages/workers/labels.worker_name') . ' مطلوب.',
            'phone_number.required' => trans('pages/workers/labels.phone_number') . 'مطلوب',
            'dop.required' => trans('validation.required'),
            'gender_id.required' => trans('validation.required'),
            'nationality.required' => trans('validation.required'),
            'postion.required' => trans('validation.required'),
            'number_of_transfer.required' => trans('validation.required'),
            'location.required' => trans('validation.required'),
            'current_salary.required' => trans('validation.required'),
            'asking_sallary.required' => trans('validation.required'),
            'accommodation.required' => trans('validation.required'),
            'IBAN.required' => trans('validation.required'),
            'ads_gate_id.required' => trans('validation.required'),
            'outsource_reference.required' => trans('validation.required'),

        ];
    }
}
