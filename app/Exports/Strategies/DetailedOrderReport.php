<?php 

namespace App\Exports\Strategies;

class DetailedOrderReport implements ReportExportStrategyInterface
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
              trans('pages/orders/labels.order_date'),
              trans('pages/orders/labels.worker_counter'),
              trans('pages/orders/labels.salary'),
              trans('pages/orders/labels.order_price_total'),
              trans('pages/orders/labels.order_status_id'),
            ];
    }

    public function map($details): array
    {
        return [
            $details ->order->serial_number,
            $details ->order->client->client_name,
            $details ->order->order_date,
            $details ->order_qty,
            $details ->order_salary_total,
            $details ->order_price_total,
            $details ->order->sataus->status_name,
        ];
    }
}
