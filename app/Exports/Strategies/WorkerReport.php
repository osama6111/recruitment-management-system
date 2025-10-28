<?php

namespace App\Exports\Strategies;

class WorkerReport implements ReportExportStrategyInterface
{
    protected $order;

    public function __construct($order)
    {
        $this ->order = $order;

    }
    public function headings(): array
    {
         # </th>

        return [
                    trans('pages/workers/labels.worker_name'),
                    trans('pages/workers/labels.residence_num'),
                    trans('pages/workers/labels.residence_date'),
                    trans('pages/workers/labels.residence_status_id'), 
                    trans('pages/workers/labels.worker_status'),
                    trans('pages/workers/labels.phone_number'),
                    trans('pages/workers/labels.nationality'),
                    trans('pages/workers/labels.postion'),
                ];
    }

    public function map($worker): array
    {
        return [
            $worker ->worker_name,
            $worker ->residence_num,
            $worker ->residence_date ,
            $worker ->residence_status_name,
            $worker ->worker_status == 1 ? 'Available' : 'Contracted',
            $worker ->phone_number,
            $worker ->nationality,
            $worker ->postion_name
        ];
    }
}