<?php 

namespace App\Exports\Strategies;

class OrderReport implements ReportExportStrategyInterface
{
    protected $order;

    public function __construct($order)
    {
        $this ->order = $order;

    }
    public function headings(): array
    {
        return [
                trans('pages/orders/labels.serial_number') , 
                trans('pages/clients/labels.client_name') , 
                trans('pages/orders/labels.order_date'),
                trans('pages/orders/labels.order_status_id'),
                trans('pages/orders/labels.worker_counter') , 
                trans('pages/orders/labels.interview_counter'), 
                trans('pages/orders/labels.contract_counter'), 
                trans('pages/orders/labels.order_value'), 
                trans('pages/orders/labels.Paid'), 
                trans('pages/orders/labels.Remaining')
            ];
    }

    public function map($order): array
    {
        return [
            $order->serial_number,
            $order->client->client_name,
            $order->created_at->format('Y-m-d'),
            $order->status->status_name ?? '',
            $order->order_details_sum_order_qty ?? 0,
            $order->interview_count ?? 0,
            $order->contract_count ?? 0,
            number_format($order->order_total, 2),
            number_format($order->paid_amount, 2),
            number_format($order->order_total - $order->paid_amount, 2),
        ];
    }
}
