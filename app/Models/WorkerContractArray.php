<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkerContractArray extends Model 
{

    protected $table = 'worker_contract_arrays';

    protected $fillable = ['worker_contract_id', 'worker_id', 'contract_created', 'contract_expire', 'contract_price'];
    protected $primaryKey = 'id';   
    public $timestamps = true;


    public function contract()
    {
        return $this ->belongsTo(WorkerContract::class, 'worker_contract_id', 'id');
    }
    public function worker()
    {
        return $this ->belongsTo(Worker::class, 'worker_id', 'id');
    }

}