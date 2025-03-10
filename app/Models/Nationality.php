<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nationality extends Model 
{

    protected $table = 'nationalities';
    protected $fillable = ['nationality_name'];
    protected $primaryKey = 'id';   
    public $timestamps = true;

}