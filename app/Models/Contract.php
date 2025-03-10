<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contract extends Model 
{

    protected $table = 'contracts';

    protected $fillable = [
                            'rating_id', 
                            'order_id', 
                            'interview_id', 
                            'worker_id', 
                            'contract_date', 
                            'contract_end',
                            'contract_salary',
                            'c_year',
                            'c_month',
                            'c_day',
                            'contract_status'
                        ];
   
    protected $primaryKey = 'id';   
    public $timestamps = true;


        // Scope لجلب العقود النشطة فقط
        public function scopeActive($query)
        {
            return $query->where('contract_status', '!=', 1);
        }

    public function interview()
    {
        return $this->belongsTo(Interview::class);
    }

    public function order()
    {
        return $this ->belongsTo(Order::class);
    }

    public function worker()
    {
        return $this->belongsTo(Worker::class);
    }

}