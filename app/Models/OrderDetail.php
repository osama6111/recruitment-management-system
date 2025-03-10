<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model 
{

    protected $table = 'order_details';

    protected $fillable = ['order_id', 'order_qty', 'nationalities', 'postions', 'salary', 'city_id', 'order_salary_total', 'order_price_total'];
    protected $primaryKey = 'id';  
    public $timestamps = true;


    public function order()
    {
        return $this ->hasOne(Order::class);
    }



}