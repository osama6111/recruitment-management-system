<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RatingArray extends Model 
{

    protected $table = 'rating_arrays';
    protected $fillable = ['rating_id', 'order_id', 'interview_id', 'worker_id', 'rating_status'];
    protected $primaryKey = 'id'; 
    public $timestamps = true;

}