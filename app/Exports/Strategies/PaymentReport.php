<?php

namespace App\Exports\Strategies;

class PaymentReport implements ReportExportStrategyInterface
{
    protected $order;

    public function __construct($order)
    {
        $this ->order = $order;

    }
    public function headings(): array
    {

        return [
                    trans('pages/orders/labels.serial_number'), 
                    trans('pages/clients/labels.client_name'), 
                    trans('pages/orderpayment/labels.price'), 
                    trans('pages/orderpayment/labels.pay_type'), 
                    trans('pages/orderpayment/labels.pay_date')
                ];
    }

    public function map($order): array
    {
        return [
            $order->order->serial_number,
            $order->order->client->client_name,
            number_format($order->price, 2),
            $order->pay_type == 1 ? trans('pages/orderpayment/labels.pay_cash') : trans('pages/orderpayment/labels.pay_card'),
            $order->pay_date,
        ];
    }
}
