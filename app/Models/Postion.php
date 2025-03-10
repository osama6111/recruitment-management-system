<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Postion extends Model 
{

    protected $table = 'postions';

    protected $fillable = ['postion_name'];
    protected $primaryKey = 'id'; 
    public $timestamps = true;

}