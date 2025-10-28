<?php 

namespace App\Exports\Strategies;

class ContractReport implements ReportExportStrategyInterface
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
            trans('pages/contracts/labels.contract_date'),
            trans('pages/contracts/labels.contract_end'),
            trans('pages/contracts/labels.contract_salary'),
            trans('pages/contracts/labels.end_thow'),


        
        ];
    }

    public function map($contract): array
    {
        return [
                    $contract ->serial_number,
                    $contract ->interview_id,
                    $contract ->worker_name,
                    $contract ->contract_date,
                    $contract ->contract_end,
                    $contract ->contract_salary,
                    $contract ->days_remaining,

        ];
    }
}
