<?php

namespace App\Http\Requests\pages;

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

    /**
     * وضع قواعد التحقق من البيانات.
     */
    public function rules()
    {
        $rules = [
            'contracts' => 'nullable|array',
        ];
    
        foreach ($this->input('contracts', []) as $index => $contract) {
            // التحقق مما إذا كان هناك أي حقل مُدخل لهذا العامل
            $hasData = false;
    
            foreach (['contract_date', 'c_year', 'c_month', 'c_day', 'contract_salary'] as $field) {
                if (!empty($contract[$field])) {
                    $hasData = true;
                    break;
                }
            }
    
            // إذا كان هناك أي بيانات مُدخلة، فاجعل كل الحقول المطلوبة
            if ($hasData) {
                $rules["contracts.$index.contract_date"] = ['required', 'date'];
                $rules["contracts.$index.c_year"] = ['required', 'integer', 'min:0'];
                $rules["contracts.$index.c_month"] = ['required', 'integer', 'min:0', 'max:12'];
                $rules["contracts.$index.c_day"] = ['required', 'integer', 'min:0', 'max:31'];
                $rules["contracts.$index.contract_salary"] = ['required', 'numeric', 'min:0'];
            }
        }
    
        return $rules;
    }
    
    
    
    

    /**
     * تخصيص رسائل الخطأ.
     */
    public function messages()
    {
        return [
            'contracts.required' => 'يجب إدخال العقود.',
            'contracts.array' => 'يجب أن تكون العقود في شكل مصفوفة.',

            'contracts.*.contract_date.required' => 'تاريخ العقد مطلوب.',
            'contracts.*.contract_date.date' => 'تاريخ العقد يجب أن يكون صالحًا.',

            'contracts.*.c_year.required' => 'عدد السنوات مطلوب.',
            'contracts.*.c_year.integer' => 'عدد السنوات يجب أن يكون رقمًا صحيحًا.',

            'contracts.*.c_month.required' => 'عدد الأشهر مطلوب.',
            'contracts.*.c_month.integer' => 'عدد الأشهر يجب أن يكون رقمًا صحيحًا.',
            'contracts.*.c_month.max' => 'عدد الأشهر يجب ألا يتجاوز 12 شهرًا.',

            'contracts.*.c_day.required' => 'عدد الأيام مطلوب.',
            'contracts.*.c_day.integer' => 'عدد الأيام يجب أن يكون رقمًا صحيحًا.',
            'contracts.*.c_day.max' => 'عدد الأيام يجب ألا يتجاوز 31 يومًا.',

            'contracts.*.contract_salary.required' => 'الراتب مطلوب.',
            'contracts.*.contract_salary.numeric' => 'الراتب يجب أن يكون رقمًا.',
            'contracts.*.contract_salary.min' => 'الراتب يجب أن يكون قيمة موجبة.',
        ];
    }
}
