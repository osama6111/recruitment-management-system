<?php 

namespace App\Repository\Order;

use App\Models\AcceptanceArray;
use App\Models\Contract;
use App\Models\Interview;
use App\Models\InterviewWorker;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderPayment;
use App\Models\RejectionArray;
use App\Models\Worker;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class OrderRepository implements OrderRepositoryInterface
{

    /**
     * جلب الطلبات بناءً على الفلاتر المحددة
     */
    public function getReportFilteredOrders($post_status, $client_name, $serial_number, $status, $fromDate, $toDate, $worker_name, $residence_num, $nationality, $postion, $residence_status_id, $worker_status, $interview_serial_number, $end_date_status)    
    {
        $filters = array_filter([
            'client_name'           => $client_name,
            'serial_number'         => $serial_number,
            'status'                => $status,
            'fromDate'              => $fromDate,
            'toDate'                => $toDate,
            'worker_name'           => $worker_name,
            'residence_num'         => $residence_num,
            'nationality'           => $nationality,
            'postion'               => $postion,
            'residence_status_id'   => $residence_status_id,
            'worker_status'         => $worker_status,
            'interview_serial_number' => $interview_serial_number,
            'end_date_status' => $end_date_status,


        ]);



        $query = match ($post_status) {
            // ✅ حالة طلبات التفاصيل
            2 => OrderDetail::query()->with(['order'])
                ->filterDetails($filters),
        
            // ✅ حالة الطلبات مع عدد المقابلات والعقود
            1 => Order::query()
                ->filters($filters)
                ->withCount(['interview', 'contracts'])
                ->withSum('orderDetails', 'order_qty'),
        
            // ✅ حالة المدفوعات
            3 => OrderPayment::query()->with('order')->filterPayments($filters),
        
            // ✅ حالة المقابلات مع عدد المقبولين والمرفوضين
            4 => Interview::query()
                ->with('order')
                ->withCount('acceptanceArrays')
                ->withCount('rejectionArray')
                ->filterInterviews($filters)
                ->orderByDesc('created_at'),
        
                
        // return $this->model->with([
        //     'worker_detail:id,worker_id,accommodation,postion_id', 
        //     'worker_detail.potition:id,postion_name', 
        //     'residence_status:id,residence_status_name'
        // ]
            // ✅ حالة العمال مع البيانات المرتبطة بهم
           5 => $workers = Worker::query()
            ->join('worker_details', 'workers.id', '=', 'worker_details.worker_id') 
            ->join('postions', 'worker_details.postion_id', '=', 'postions.id') // ✅ التصحيح هنا
            ->join('residence_status', 'workers.residence_status_id', '=', 'residence_status.id') 
            ->select([
                'workers.id', 
                'workers.worker_name',
                'workers.residence_num',
                'workers.residence_date',
                'workers.residence_status_id',
                'workers.worker_status',
                'workers.created_at', // ✅ مطلوب لـ orderByDesc
                'postions.postion_name', // ✅ التصحيح هنا
                'worker_details.nationality', 
                'worker_details.phone_number', 
                'residence_status.residence_status_name'
            ])
                ->filterWorkers($filters)
                ->orderByDesc('workers.created_at'),
        
            // ✅ حالة مقابلات (ربما غير مكتملة؟)
            6 => InterviewWorker::query()
                ->join('workers', 'interview_workers.worker_id', '=', 'workers.id')
                ->join('orders', 'interview_workers.order_id', '=', 'orders.id')
                ->select([
                    'interview_workers.*',
                    'workers.worker_name',
                    'orders.serial_number',
                    ])
                ->filterInterviewDetails($filters)
                ->orderByDesc('interview_workers.created_at'),  
                
            7 => AcceptanceArray::query()
                ->join('workers', 'acceptance_arrays.worker_id', '=', 'workers.id')
                ->join('orders', 'acceptance_arrays.order_id', '=', 'orders.id')
                ->select([
                    'acceptance_arrays.*',
                    'workers.worker_name',
                    'orders.serial_number',
                    ])
                ->filterAcceptances($filters)
                ->orderByDesc('acceptance_arrays.created_at'), 
                
                8 => RejectionArray::query()
                ->join('workers', 'rejection_array.worker_id', '=', 'workers.id')
                ->join('orders', 'rejection_array.order_id', '=', 'orders.id')
                ->select([
                    'rejection_array.*',
                    'workers.worker_name',
                    'orders.serial_number',
                    ])
                ->filterRejections($filters)
                ->orderByDesc('rejection_array.created_at'), 

                9 => Contract::query()
                ->join('workers', 'contracts.worker_id', '=', 'workers.id')
                ->join('orders', 'contracts.order_id', '=', 'orders.id')
                ->select([
                    'contracts.*',
                    'contracts.contract_date',  // تأكيد استرجاع التواريخ
                    'contracts.contract_end',
                    DB::raw('DATEDIFF(contracts.contract_end, CURDATE()) as days_remaining'),
                    DB::raw('DATEDIFF(contracts.contract_end, contracts.contract_date) as days_difference'),
                    'workers.worker_name',
                    'orders.serial_number',
                ])
                ->filterContracts($filters)
                ->orderByDesc('contracts.created_at'),
            // ✅ في حالة لم يكن هناك `post_status` مطابق، يرجع استعلام فارغ بدلاً من خطأ
            default => Worker::query()->whereRaw('1 = 0')
        };







        
        // ✅ تنفيذ الاستعلام وإرجاع النتيجة
        return $query;
        
    }
    
    
    

}