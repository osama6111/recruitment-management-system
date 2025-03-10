<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdsGate extends Model 
{

    protected $table = 'ads_gates';

    
    protected $fillable = ['ads_gate_name'];
    protected $primaryKey = 'id';   
    public $timestamps = true;

}