<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Interview extends Model 
{



    protected $table = 'interviews';

    protected $fillable = ['order_id', 'date_day', 'time_day', 'location_id', 'interview_type', 'close_status','interview_status_id'];
    
    protected $primaryKey = 'id';   
    public $timestamps = true;


    public function order()
    {
        return $this ->belongsTo(Order::class, 'order_id', 'id');
    }

    public function worker_lists()
    {
        return $this ->hasMany(InterviewWorker::class);
    }

    public function location()
    {
        return $this ->belongsTo(Location::class);
    }


    public function status()
    {
        return $this ->hasOne(InterviewStatus::class, 'id', 'interview_status_id');
    }

}