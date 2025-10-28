<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class OrderPayment extends Model 
{

    protected $table = 'order_payments';

    protected $fillable = ['order_id', 'client_id', 'price', 'pay_type', 'pay_date', 'payment_receipt_file'];
    protected $primaryKey = 'id'; 
    public $timestamps = true;

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'id');
    }
    
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function scopeFilterPayments($query, $filters)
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


            ->when(isset($filters['fromDate']) && $filters['fromDate'], function ($q) use ($filters) {
                $q->whereDate('created_at', '>=', Carbon::parse($filters['fromDate'])->toDateString());
            })
            ->when(isset($filters['toDate']) && $filters['toDate'], function ($q) use ($filters) {
                $q->whereDate('created_at', '<=', Carbon::parse($filters['toDate'])->toDateString());
            });


    }
}