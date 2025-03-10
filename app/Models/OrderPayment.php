<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderPayment extends Model 
{

    protected $table = 'order_payments';

    protected $fillable = ['order_id', 'client_id', 'price', 'pay_type', 'pay_date'];
    protected $primaryKey = 'id'; 
    public $timestamps = true;

    public function order()
    {
        return $this->hasOne(Order::class);
    }

}