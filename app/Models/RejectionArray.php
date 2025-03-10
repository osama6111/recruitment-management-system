<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RejectionArray extends Model 
{
    protected $table = 'rejection_array';
    protected $fillable = ['rejection_id', 'order_id', 'interview_id', 'worker_id'];
    protected $primaryKey = 'id';  
    public $timestamps = true;

    public function worker()
    {
        return $this->belongsTo(Worker::class);
    }

}