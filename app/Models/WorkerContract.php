<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkerContract extends Model 
{

    
    protected $table = 'worker_contracts';
    protected $fillable = ['order_id'];
    protected $primaryKey = 'id';   
    public $timestamps = true;


    public function contract_arrays()
    {
        return $this ->hasMany(WorkerContractArray::class, 'worker_contract_id', 'id');
    }

    public function order()
    {
        return $this ->belongsTo(Order::class, 'order_id', 'id');
    }

}