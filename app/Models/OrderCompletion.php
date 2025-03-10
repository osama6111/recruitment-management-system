<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderCompletion extends Model 
{

    protected $table = 'order_completions';
    protected $fillable = ['order_id', 'completion_date', 'total_paid'];
    protected $primaryKey = 'id';  
    public $timestamps = false;

    public function order()
    {
        return $this ->belongsTo(Order::class, 'order_id', 'id');
    }

}