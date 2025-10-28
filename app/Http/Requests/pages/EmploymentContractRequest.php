<?php

namespace App\Http\Requests\Pages;

use Illuminate\Foundation\Http\FormRequest;

class EmploymentContractRequest extends FormRequest
{
    /**
     * تحديد صلاحيات المستخدم لإرسال الطلب.
     */
    public function authorize()
    {
        return true; // يمكن تغييره حسب الحاجة
    }

    public function rules(): array
    {
        return [
            'contract_date' => 'Required',
            'c_year' => 'Required',
            'c_month' => 'Required',
            'c_day' => 'Required',
            'contract_salary' => 'Required',
            'worker_id' => 'Required',

        ];
    }
    
    public function messages(): array
    {
        $currentLocale = app()->getLocale();
        $requiredText = ($currentLocale === 'ar') ? 'مطلوب' : 'Required';
    
        return [
            'contract_date.Required' => trans('pages/employmentcontracts/labels.contract_date') . ' ' . $requiredText,
            'c_year.Required' => trans('pages/employmentcontracts/labels.c_year') . ' ' . $requiredText,
            'c_month.Required' => trans('pages/employmentcontracts/labels.c_month') . ' ' . $requiredText,
            'c_day.Required' => trans('pages/employmentcontracts/labels.c_day') . ' ' . $requiredText,
            'contract_salary.Required' => trans('pages/employmentcontracts/labels.contract_salary') . ' ' . $requiredText,
            'worker_id.Required' => trans('pages/employmentcontracts/labels.worker_id') . ' ' . $requiredText,

        ];
    }
}
