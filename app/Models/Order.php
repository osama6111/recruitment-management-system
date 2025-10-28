<?php

namespace App\Models;

use Flasher\Laravel\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Order extends Model 
{

    protected $table = 'orders';

    protected $fillable = ['client_id', 'client_nationality', 'serial_number', 'price_total', 'payment_total',  'order_date', 'order_status_id', 'interview_counter', 'worker_counter', 'sharing_status', 'order_transfer_file'];
    protected $primaryKey = 'id';  
    public $timestamps = true;



        // تعريف Scope لحالة الطلب "قيد المتابعة"
        public function scopeWorking(Builder $query)
        {
            return $query->where('order_status_id', 1);
        }
        public function scopePending(Builder $query)
        {
            return $query->where('order_status_id', 2);
        }
        public function scopeComplete(Builder $query)
        {
            return $query->where('order_status_id', 3);
        }
        public function scopeCancel(Builder $query)
        {
            return $query->where('order_status_id', 4);
        }

        public function scopeFilters($query, $filters)
        {
            $query
                ->when($filters['client_name'] ?? null, fn($q, $client_name) => 
                    $q->whereHas('client', fn($q) => 
                        $q->where('client_name', 'like', "%{$client_name}%")
                    )
                )
                ->when($filters['serial_number'] ?? null, fn($q, $serial_number) => 
                    $q->where('serial_number', $serial_number)
                )
                ->when($filters['status'] ?? null, fn($q, $status) => 
                    $q->where('order_status_id', $status)
                )
                ->when($filters['fromDate'] ?? null, fn($q, $fromDate) => 
                    $q->whereDate('created_at', '>=', Carbon::parse($fromDate)->toDateString())
                )
                ->when($filters['toDate'] ?? null, fn($q, $toDate) => 
                    $q->whereDate('created_at', '<=', Carbon::parse($toDate)->toDateString())
                );
        }
        

        
        

   

    




    public function detail()
    {
        return $this ->hasOne(OrderDetail::class);
    }

    public function interview()
    {
        return $this ->hasMany(Interview::class);
    }
    public function client()
    {
        return $this ->belongsTo(Client::class);
    }
    public function orderComments()
    {
        return $this->hasOne(OrderComment::class, 'order_id');
    }

    // علاقة الطلب مع الإكمالات
    public function orderCompletions()
    {
        return $this->hasOne(OrderCompletion::class, 'order_id');
    }

    // علاقة الطلب مع التفاصيل
    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class, 'order_id');
    }

    // علاقة الطلب مع المدفوعات
    public function orderPayments()
    {
        return $this->hasMany(OrderPayment::class, 'order_id');
    }

    // علاقة الطلب مع المرفوضين
    public function orderRejections()
    {
        return $this->hasOne(OrderRejection::class, 'order_id');
    }

    // علاقة الطلب مع التقييمات
    public function ratings()
    {
        return $this->hasMany(Rating::class, 'order_id');
    }

    // علاقة الطلب مع العمال المقبولين
    public function acceptanceArrays()
    {
        return $this->hasMany(AcceptanceArray::class, 'order_id');
    }

    // علاقة الطلب مع العقود
    public function contracts()
    {
        return $this->hasMany(Contract::class, 'order_id');
    }

    // علاقة الطلب مع المقابلات
    public function interviews()
    {
        return $this->hasMany(Interview::class, 'order_id');
    }

    // علاقة الطلب مع العمال في المقابلات
    public function interviewWorkers()
    {
        return $this->hasMany(InterviewWorker::class, 'order_id');
    }

    // علاقة الطلب مع العمال المرفوضين
    public function rejectionArray()
    {
        return $this->hasMany(RejectionArray::class, 'order_id');
    }

    // علاقة الطلب مع التقييمات (rating_arrays)
    public function ratingArrays()
    {
        return $this->hasMany(RatingArray::class, 'order_id');
    }

    // علاقة الطلب مع الرفض
    public function rejections()
    {
        return $this->hasMany(Rejection::class, 'order_id');
    }

    // علاقة الطلب مع القبولات
    public function acceptances()
    {
        return $this->hasMany(Acceptance::class, 'order_id');
    }

    public function sataus()
    {
        return $this ->belongsTo(OrderStatus::class, 'order_status_id', 'id');
    }


    // public static function getTotalOrderPrice($post_data)
    // {
    //     $order_qty = static::getClearData($post_data['order_qty']);
    //     $salary = static::getClearData($post_data['salary']);
    
    //     return array_sum(array_map(fn($q, $s) => $q * $s, $order_qty, $salary));
    // }
    
    public static function getTotalOrderWorkers($workers_array)
    {
        return array_sum($workers_array);
    }

    public static function getSumTotalPrice($price_array)
    {
        return array_sum($price_array);
    }



    public static function handelOrderStatus($order_id)
    {
        $order = Order::where('id', '=', $order_id)->first();

        $interviewModels = Interview::where('order_id', '=', $order_id)->get();


        $status = 0;
        if(!empty($interviewModels))
        {
            foreach($interviewModels as $interviewModel)
            {
                if($interviewModel ->close_status == 1)
                {

                    $interview_worker_list = InterviewWorker::where('interview_id', '=', $interviewModel ->id)->get();

                    $counter = $interview_worker_list->where('accepts_status', 1)->count();
                    if($counter <= $order ->worker_counter)
                    {
                        $status = 5;
                    } 
                    elseif($counter >= $order ->worker_counter)
                    {
                        $status = 4;
                    }

                }else{
                    $status = 3;
                }

                $order ->order_status_id = $status;
                $order ->save();

                return true;
            }
            
        }
        $order ->order_status_id = $status;
        $order ->save();
        return true;



        
        

    }


    public static function getAvaliableWorkersAjax($order_id = null , $ajax_status)
    {
        $workers_array = [];
     
        $orderId = $order_id;
  
        // $rejection = RejectionArray::where('order_id', $orderId)->pluck('worker_id')->toArray();
        // $acceptance = AcceptanceArray::where('order_id', $orderId)->pluck('worker_id')->toArray();
        $Contracr_array = Contract::select('worker_id')->pluck('worker_id')->toArray();

  
        // $workers_array = array_merge($rejection, $acceptance);
  

        $workers = Worker::
            with([
                'worker_detail' => function ($query) {
                    $query->select('worker_id', 'nationality', 'current_salary', 'asking_sallary', 'postion_id')
                    ->with(['potition:id,postion_name']);
                },
                'residence_status:id,residence_status_name'
            ])
            ->whereNotIn('id', $Contracr_array)
            ->get();
  
       if($ajax_status)
       {
            return response()->json($workers);
       }else{
            return $workers;
       }
        
    }

    protected static function boot()
    {
        parent::boot();
    
        static::deleting(function ($order) {
            // 1️⃣ جلب جميع معرفات التقييمات المرتبطة بالطلب
            $ratingIds = $order->ratings()->pluck('id')->toArray();
    
            // 2️⃣ حذف جميع القبولات المرتبطة بهذه التقييمات أولًا
            if (!empty($ratingIds)) {
                \App\Models\Acceptance::whereIn('rating_id', $ratingIds)->delete();
            }
    
            // 3️⃣ حذف جميع التقييمات المرتبطة بالطلب
            $order->ratings()->delete();
    
            // 4️⃣ حذف جميع البيانات الأخرى المرتبطة بالطلب
            $order->orderComments()->delete();
            $order->orderCompletions()->delete();
            $order->orderDetails()->delete();
            $order->orderPayments()->delete();
            $order->orderRejections()->delete();
            $order->rejections()->delete();
            $order->rejectionArray()->delete();
            $order->interviews()->delete();
            $order->ratingArrays()->delete();
            $order->interviewWorkers()->delete();
            $order->contracts()->delete();
            $order->acceptanceArrays()->delete();
            $order->acceptances()->delete();
        });
    }
    


    




}