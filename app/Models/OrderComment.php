<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderComment extends Model 
{

    protected $table = 'order_comments';

  
    protected $fillable = ['order_id', 'comment'];
    protected $primaryKey = 'id';  
    public $timestamps = true;

    public function order()
    {
        return $this ->belongsTo(Order::class, 'order_id', 'id');
    }

}