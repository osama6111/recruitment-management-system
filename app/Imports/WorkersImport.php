<?php

namespace App\Imports;

use App\Models\Worker;
use App\Models\WorkerDetail;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class WorkersImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {


                // ✅ التحقق من الحقول الإجبارية
                $validator = Validator::make($row, [
                    'worker_name'    => 'required|string',
                    'phone_number'   => 'required|string',
                    'residence_num'  => 'required|unique:workers,residence_num',
                    'postion_id'        => 'required|int',
                ]);

        
                if ($validator->fails()) {
                    return null; // إذا كانت هناك أخطاء، يتم تخطي الصف
                }


        // dd($row);
                // التحقق من القيم الإلزامية
        if (
                empty($row['worker_name']) ||   // الاسم مطلوب
                empty($row['phone_number']) ||  // رقم الهاتف مطلوب
                empty($row['residence_num']) || // رقم الإقامة مطلوب
                empty($row['postion_id'])          // المهنة مطلوبة
            ) {
                return null; // تخطي السجل إذا كانت البيانات ناقصة
            }

            // dd($row);
        // البحث عن العامل باستخدام رقم الإقامة، وإذا لم يكن موجودًا يتم إنشاؤه
// التحقق من عدم وجود العامل مسبقًا
if (!Worker::where('residence_num', $row['residence_num'])->exists()) {
    $worker = new Worker([
        'worker_name'         => $row['worker_name'],
        'residence_num'       => $row['residence_num'],
        'residence_date'      => $row['residence_date'],
        'residence_status_id' => $row['residence_status_id'],
        'worker_status'       => 1, // الحالة الافتراضية
    ]);
    $worker->save(); // حفظ العامل في قاعدة البيانات
}


        // التأكد من أن العامل تم إنشاؤه بنجاح
        if (!$worker instanceof Worker) {
            return null; // تجنب الأخطاء إذا لم يتم إنشاء العامل بنجاح
        }

        // إضافة التفاصيل إلى worker_details إذا لم تكن موجودة مسبقًا
        if (!WorkerDetail::where('worker_id', $worker->id)->exists()) {
            WorkerDetail::create([
                'worker_id'          => $worker->id,
                'dop'                => $row['dop'],
                'gender_id'          => $row['gender_id'],
                'phone_number'       => $row['phone_number'],
                'nationality'     => $row['nationality'],
                'postion_id'         => $row['postion_id'],
                'number_of_transfer' => $row['number_of_transfer'],
                'location'        => $row['location'],
                'current_salary'     => $row['current_salary'],
                'asking_sallary'      => $row['asking_sallary'],
                'accommodation'   => $row['accommodation'],
                'IBAN'               => $row['iban'],
                'email'              => $row['email'],
                'outsource_reference'=> $row['outsource_reference'],
                'ads_gate_id'        => $row['ads_gate_id'],
            ]);
        }

        return $worker;
    }
}
