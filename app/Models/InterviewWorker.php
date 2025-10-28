<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class InterviewWorker extends Model 
{

    protected $table = 'interview_workers';

    protected $fillable = [
                            'interview_id', 
                            'worker_id', 
                            'order_id', 
                            'notes'
                        ];
                        
    protected $primaryKey = 'id';   
    public $timestamps = true;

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
        return $this->belongsTo(Worker::class, 'worker_id');
    }

  
    public function scopeFilterInterviewDetails($query, $filters)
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
            });
    }


}