<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rejection extends Model 
{

    protected $table = 'rejections';
    protected $fillable = ['rating_id', 'order_id', 'rejection_count'];
    protected $primaryKey = 'id';   
    public $timestamps = true;

    public function order()
    {
        return $this ->belongsTo(Order::class, 'order_id', 'id');
    }

    public function rejectionArrays()
    {
        return $this->hasMany(RejectionArray::class, 'order_id');
    }

}