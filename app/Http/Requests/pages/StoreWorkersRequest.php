<?php

namespace App\Http\Requests\Pages;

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
            // 'email' => 'required',
            // 'phone_number' => 'required',
            "residence_num" => "required",
            "residence_status_id" => "required",
            "residence_date" => "required",
            // 'dop' => 'required',
            // 'gender_id' => 'required',
            // 'nationality' => 'required',
            'postion_id' => 'required',
            // 'number_of_transfer' => 'required',
            // 'location' => 'required',
            // 'current_salary' => 'required',
            // 'asking_sallary' => 'required',
            // 'accommodation' => 'required',
            // 'IBAN' => 'required',
            // 'ads_gate_id' => 'required',
            // 'outsource_reference' => 'required',
            // 'profile_image' => 'required',
            // 'cv_file' => 'required',

        ];


    }

    public function messages()
    {
        $currentLocale = app()->getLocale();
        $requiredText = ($currentLocale === 'ar') ? 'مطلوب' : 'Required';

        return [
            

            
            'worker_name.required' =>  trans('pages/workers/labels.worker_name') . ' ' . $requiredText,
            // 'phone_number.required' => trans('pages/workers/labels.phone_number') . $requiredText,
            // 'email.required' => trans('pages/workers/labels.email') . $requiredText,
            "residence_num.required" =>  trans('pages/workers/labels.residence_num') . $requiredText,
            "residence_status_id.required" =>  trans('pages/workers/labels.residence_status_id') . $requiredText,
            "residence_date.required" =>  trans('pages/workers/labels.residence_date') . $requiredText,
            // 'dop.required' => trans('validation.required') . $requiredText,
            // 'gender_id.required' => trans('validation.required') . $requiredText,
            // 'nationality.required' => trans('validation.required') . $requiredText,
            'postion_id.required' => trans('validation.required') . $requiredText,
            // 'number_of_transfer.required' => trans('validation.required') . $requiredText,
            // 'location.required' => trans('validation.required') . $requiredText,
            // 'current_salary.required' => trans('validation.required') . $requiredText,
            // 'asking_sallary.required' => trans('validation.required') . $requiredText,
            // 'accommodation.required' => trans('validation.required') . $requiredText,
            // 'IBAN.required' => trans('validation.required') . $requiredText,
            // 'ads_gate_id.required' => trans('validation.required') . $requiredText,
            // 'outsource_reference.required' => trans('validation.required') . $requiredText,
            // 'profile_image.required' => trans('validation.required') . $requiredText,
            // 'cv_file.required' => trans('validation.required') . $requiredText,


        ];
    }
}
