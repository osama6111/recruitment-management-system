<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcceptanceArray extends Model 
{
    protected $table = 'acceptance_arrays';
    protected $fillable = ['acceptance_id', 'order_id', 'interview_id', 'worker_id'];
    protected $primaryKey = 'id';   
    public $timestamps = true;


    public function worker()
    {
        return $this->belongsTo(Worker::class);
    }
    public function order()
    {
        return $this ->belongsTo(Order::class, 'order_id', 'id');
    }

}