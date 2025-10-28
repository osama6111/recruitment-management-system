<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Contract extends Model 
{

    protected $table = 'contracts';

    protected $fillable = [
                            'rating_id', 
                            'order_id', 
                            'interview_id', 
                            'worker_id', 
                            'contract_date', 
                            'contract_end',
                            'contract_salary',
                            'c_year',
                            'c_month',
                            'c_day',
                            'contract_status'
                        ];
   
    protected $primaryKey = 'id';   
    public $timestamps = true;


        // Scope لجلب العقود النشطة فقط
        public function scopeActive($query)
        {
            return $query->where('contract_status', '!=', 1);
        }

        public function interview()
        {
            return $this->belongsTo(Interview::class);
        }
    
        public function order()
        {
            return $this ->belongsTo(Order::class, 'order_id');
        }
    
        public function worker()
        {
            return $this->belongsTo(Worker::class);
        }
    

        
        public function scopeFilterContracts($query, $filters)
        {
            $query
                ->when(isset($filters['interview_serial_number']) && $filters['interview_serial_number'], function ($q) use ($filters) {
                    $q->whereHas('interview', function ($q) use ($filters) {
                        $q->where('id', $filters['interview_serial_number']);
                    });
                })
                ->when(isset($filters['worker_name']) && $filters['worker_name'], function ($q) use ($filters) {
                    $q->whereHas('worker', function ($q) use ($filters) {
                        $q->where('worker_name', $filters['worker_name']);
                    });
                })
                ->when(isset($filters['serial_number']) && $filters['serial_number'], function ($q) use ($filters) {
                    $q->whereHas('order', function ($q) use ($filters) {
                        $q->where('serial_number', $filters['serial_number']);
                    });
                })
                ->when(isset($filters['status']) && $filters['status'], function ($q) use ($filters) {
                    $q->where('contract_status', $filters['status']);
                })
                ->when(isset($filters['end_date_status']) && is_numeric($filters['end_date_status']), function ($q) use ($filters) {
                    $q->whereRaw('DATEDIFF(contract_end, CURDATE()) <= ?', [$filters['end_date_status']])
                      ->whereRaw('DATEDIFF(contract_end, CURDATE()) >= 0'); // استبعاد العقود المنتهية
                });
        }
        

}