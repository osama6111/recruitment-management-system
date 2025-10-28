<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Residence extends Model 
{

    protected $table = 'residence_status';

    protected $fillable = ['residence_status_name'];
    protected $primaryKey = 'id'; 
    public $timestamps = true;

}