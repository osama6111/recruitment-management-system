<?php 

namespace App\Exports\Factories;


use App\Exports\OrderReportsExport;
use Illuminate\Support\Collection;

class ReportExportFactory
{
    public static function create($orders, int $post_status): OrderReportsExport
    {
        return new OrderReportsExport($orders, $post_status);
    }
}
