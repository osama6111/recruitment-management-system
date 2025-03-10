<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Worker extends Model 
{
    protected $table = 'workers';
    protected $fillable = ['worker_name', 'residence_num', 'residence_date', 'residence_status_id', 'worker_status'];
    protected $primaryKey = 'id';   
    public $timestamps = true;



    public function worker_detail()
    {
        return $this ->hasOne(WorkerDetail::class);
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

