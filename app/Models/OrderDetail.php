<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
class OrderDetail extends Model 
{

    protected $table = 'order_details';

    protected $fillable = ['order_id', 'order_qty', 'nationalities', 'hours_duty', 'postions', 'salary', 'city_id', 'order_salary_total', 'order_price_total'];
    protected $primaryKey = 'id';  
    public $timestamps = true;


    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    

    public function scopeFilterDetails($query, $filters)
    {
        $query
            ->when(isset($filters['client_name']) && $filters['client_name'], function ($q) use ($filters) {
                $q->whereHas('order', function ($q) use ($filters) {
                    $q->whereHas('client', function ($q) use ($filters) {
                        $q->where('client_name', 'like', "%{$filters['client_name']}%");
                    });
                });
            })
            ->when(isset($filters['serial_number']) && $filters['serial_number'], function ($q) use ($filters) {
                $q->whereHas('order', function ($q) use ($filters) {
                    $q->where('serial_number', $filters['serial_number']);
                });
            })
            ->when(isset($filters['status']) && $filters['status'], function ($q) use ($filters) {
                $q->whereHas('order', function ($q) use ($filters) {
                    $q->whereHas('sataus', function ($q) use ($filters) {
                        $q->where('status_name', $filters['status']);
                    });
                });
            })
            ->when(isset($filters['fromDate']) && $filters['fromDate'], function ($q) use ($filters) {
                $q->whereDate('created_at', '>=', Carbon::parse($filters['fromDate'])->toDateString());
            })
            ->when(isset($filters['toDate']) && $filters['toDate'], function ($q) use ($filters) {
                $q->whereDate('created_at', '<=', Carbon::parse($filters['toDate'])->toDateString());
            });
    }
    



}