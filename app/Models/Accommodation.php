<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Accommodation extends Model 
{

    protected $table = 'accommodations';

    protected $fillable = ['accommodation_name'];
    protected $primaryKey = 'id';   
    public $timestamps = true;

}