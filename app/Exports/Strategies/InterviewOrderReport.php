<?php 

namespace App\Exports\Strategies;

class InterviewOrderReport implements ReportExportStrategyInterface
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
                    trans('pages/clients/labels.client_name') , 
                    trans('pages/interviews/labels.time_day'), 
                    trans('pages/interviews/labels.interview_type'), 
                    trans('pages/interviews/labels.location_id') , 
                    trans('pages/interviews/labels.accepnes') , 
                    trans('pages/interviews/labels.rejetion')
                ];
    }

    public function map($intreview): array
    {
        return [

            $intreview ->order->serial_number,
            $intreview ->id,
            $intreview ->order->client->client_name,
            $intreview ->date_day.'/'.$intreview ->time_day,
            $intreview ->interview_type == 1 ? trans('pages/interviews/labels.interview_type_1') : trans('pages/interviews/labels.interview_type_2'),
            $intreview ->location,
            $intreview ->acceptance_arrays_count ?? 0,
            $intreview ->rejection_array_count ?? 0,
        ];
    }
}
