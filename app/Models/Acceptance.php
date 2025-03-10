<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Acceptance extends Model 
{
    protected $table = 'acceptances';
    protected $fillable = ['rating_id', 'order_id', 'acceptance_count'];
    protected $primaryKey = 'id';   
    public $timestamps = true;

    public function order()
    {
        return $this ->belongsTo(Order::class, 'order_id', 'id');
    }


}