<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gender extends Model 
{

    protected $table = 'genders';
    protected $fillable = ['gender_name'];
    protected $primaryKey = 'id';   
    public $timestamps = true;

}