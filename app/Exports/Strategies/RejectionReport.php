<?php 

namespace App\Exports\Strategies;

class RejectionReport implements ReportExportStrategyInterface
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

    public function map($rejaction): array
    {
        return [
                    $rejaction ->serial_number,
                    $rejaction ->interview_id,
                    $rejaction ->worker_name ,
                    $rejaction ->notes,
        ];
    }
}
