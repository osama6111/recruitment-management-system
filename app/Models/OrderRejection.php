<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderRejection extends Model 
{

    protected $table = 'order_rejections';
    protected $fillable = ['order_id', 'rejection_date', 'rejection_reason', 'iban_number', 'bank_name', 'rejection_file'];
    protected $primaryKey = 'id';  
    public $timestamps = true;

    public function order()
    {
        return $this ->belongsTo(Order::class, 'order_id', 'id');
    }

}