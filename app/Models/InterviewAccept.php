<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InterviewAccept extends Model 
{

    protected $table = 'interview_accepts';

    protected $fillable = ['interview_id', 'worker_id', 'notes'];
    
    protected $primaryKey = 'id';  
    public $timestamps = true;

    public function interview()
    {
        return $this->hasOne('Interview');
    }

}