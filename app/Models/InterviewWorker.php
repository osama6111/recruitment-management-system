<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
        return $this ->belongsTo(Order::class);
    }

    public function worker()
    {
        return $this->belongsTo(Worker::class);
    }

}