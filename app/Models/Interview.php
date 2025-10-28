<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Interview extends Model 
{



    protected $table = 'interviews';

    protected $fillable = ['order_id', 'date_day', 'time_day', 'location', 'interview_type', 'close_status','interview_status_id'];
    
    protected $primaryKey = 'id';   
    public $timestamps = true;


    public function order()
    {
        return $this ->belongsTo(Order::class, 'order_id', 'id');
    }

    public function worker()
    {
        return $this ->belongsTo(Worker::class);
    }

    public function worker_lists()
    {
        return $this ->hasMany(InterviewWorker::class);
    }

    // علاقة الطلب مع التقييمات (rating_arrays)
    public function ratingArrays()
    {
        return $this->hasMany(RatingArray::class);
    }
    
    // علاقة الطلب مع العمال المقبولين
    public function acceptanceArrays()
    {
        return $this->hasMany(AcceptanceArray::class);
    }

    // علاقة الطلب مع العمال المرفوضين
    public function rejectionArray()
    {
        return $this->hasMany(RejectionArray::class);
    }

    public function contract()
    {
        return $this->hasMany(Contract::class);
    }


    public function status()
    {
        return $this ->hasOne(InterviewStatus::class, 'id', 'interview_status_id');
    }

    public function scopeFilterInterviews($query, $filters)
    {
        $query
            ->when(isset($filters['client_name']) && $filters['client_name'], function ($q) use ($filters) {
                $q->whereHas('order', function ($q) use ($filters) {
                    $q->whereHas('client', function ($q) use ($filters) {
                        $q->where('client_name', 'like', "%{$filters['client_name']}%");
                    });
                });
            })
            ->when(isset($filters['serial_number']) && $filters['serial_number'], function ($q) use ($filters) {
                $q->whereHas('order', function ($q) use ($filters) {
                    $q->where('serial_number', $filters['serial_number']);
                });
            })
            ->when(isset($filters['status']) && $filters['status'], function ($q) use ($filters) {
                $q->whereHas('order', function ($q) use ($filters) {
                    $q->whereHas('sataus', function ($q) use ($filters) {
                        $q->where('status_name', $filters['status']);
                    });
                });
            })
            ->when(isset($filters['fromDate']) && $filters['fromDate'], function ($q) use ($filters) {
                $q->whereDate('created_at', '>=', Carbon::parse($filters['fromDate'])->toDateString());
            })
            ->when(isset($filters['toDate']) && $filters['toDate'], function ($q) use ($filters) {
                $q->whereDate('created_at', '<=', Carbon::parse($filters['toDate'])->toDateString());
            });
    }

}