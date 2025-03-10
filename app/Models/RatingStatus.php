<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RatingStatus extends Model 
{
    protected $table = 'rating_status';
    protected $fillable = ['rating_status_name'];
    protected $primaryKey = 'id'; 
    public $timestamps = true;

}