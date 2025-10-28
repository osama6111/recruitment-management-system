<?php 

namespace App\Exports\Strategies;

class AcceptanceReport implements ReportExportStrategyInterface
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
                trans('pages/interviews/labels.serial_number'),
                trans('pages/workers/labels.worker_name'),
                trans('pages/workers/labels.notes'),

        ];
    }

    public function map($accepnace): array
    {
        return [
                $accepnace ->serial_number,
                $accepnace ->interview_id,
                $accepnace ->worker_name ,
                $accepnace ->notes,
        ];
    }
}
