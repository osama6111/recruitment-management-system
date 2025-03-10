<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InterviewStatus extends Model 
{

    protected $table = 'interview_status';

    
    protected $fillable = ['interview_sataus_name'];
    protected $primaryKey = 'id';   

    public $timestamps = true;

}