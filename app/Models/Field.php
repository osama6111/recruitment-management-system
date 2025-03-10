<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Field extends Model 
{

    protected $table = 'fields';

    protected $fillable = ['field_name'];
    protected $primaryKey = 'id';   
    public $timestamps = true;

}