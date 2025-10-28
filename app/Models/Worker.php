<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Worker extends Model 
{
    protected $table = 'workers';
    protected $fillable = ['worker_name', 'worker_id', 'residence_num', 'residence_date', 'residence_status_id', 'worker_status'];
    protected $primaryKey = 'id';   
    public $timestamps = true;



    
    public function scopeFilterWorkers($query, $filters)
    {
        

        $query
            ->when(isset($filters['worker_name']) && $filters['worker_name'], function ($q) use ($filters) {
                    $q->where('worker_name', 'like', "%{$filters['worker_name']}%");
            })
            ->when(isset($filters['residence_status_id']) && $filters['residence_status_id'], function ($q) use ($filters) {
                $q->where('residence_status_id', $filters['residence_status_id']);
            })
            ->when(isset($filters['worker_status']) && $filters['worker_status'], function ($q) use ($filters) {
                $q->where('worker_status', $filters['worker_status']);
            })
            ->when(isset($filters['residence_num']) && $filters['residence_num'], function ($q) use ($filters) {
                $q->where('residence_num', $filters['residence_num']);
            })
            ->when(isset($filters['nationality']) && $filters['nationality'], function ($q) use ($filters) {
                $q->whereHas('worker_detail', function($q) use($filters) {
                    $q->where('nationality', $filters['nationality']);
                });
            })
            ->when(isset($filters['postion']) && $filters['postion'], function ($q) use ($filters) {
                $q->whereHas('worker_detail', function($q) use($filters) {
                    $q->where('postion', $filters['postion']);
                });
            });

    }

    public function worker_detail()
    {
        return $this ->hasOne(WorkerDetail::class, 'worker_id');
    }

    public function residence_status()
    {
        return $this ->belongsTo(ResidenceStatus::class);
    }

    public function acceptanceArrays() {
        return $this->hasMany(AcceptanceArray::class, 'worker_id');
    }

    public function contracts() {
        return $this->hasMany(Contract::class, 'worker_id');
    }

    public function interviewWorkers() {
        return $this->hasMany(InterviewWorker::class, 'worker_id');
    }

    public function ratingArrays() {
        return $this->hasMany(RatingArray::class, 'worker_id');
    }

    public function rejectionArray() {
        return $this->hasMany(RejectionArray::class, 'worker_id');
    }

        // عند حذف العامل يتم حذف جميع السجلات المرتبطة به تلقائيًا
        protected static function boot()
        {
            parent::boot();
            static::deleting(function ($worker) {
                $worker->acceptanceArrays()->delete();
                $worker->contracts()->delete();
                $worker->interviewWorkers()->delete();
                $worker->ratingArrays()->delete();
                $worker->rejectionArray()->delete();
                $worker->worker_detail()->delete();
            });
        }

}

