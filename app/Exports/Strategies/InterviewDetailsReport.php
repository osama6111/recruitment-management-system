<?php 

namespace App\Exports\Strategies;

class InterviewDetailsReport implements ReportExportStrategyInterface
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

    public function map($detail): array
    {
        return [

            $detail ->serial_number,
            $detail ->interview_id,
            $detail ->worker_name ,
            $detail ->notes,

        ];
    }
}
