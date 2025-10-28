<?php

namespace App\Exports\Factories;

use App\Exports\Strategies\AcceptanceReport;
use App\Exports\Strategies\ContractReport;
use App\Exports\Strategies\DetailedOrderReport;
use App\Exports\Strategies\FinancialOrderReport;
use App\Exports\Strategies\InterviewDetailsReport;
use App\Exports\Strategies\InterviewOrderReport;
use App\Exports\Strategies\OrderReport;
use App\Exports\Strategies\PaymentReport;
use App\Exports\Strategies\RejectionReport;
use App\Exports\Strategies\ReportExportStrategyInterface;
use App\Exports\Strategies\WorkerReport;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ExportFactory
{
    public static function create(int $post_status, Builder $orders): ReportExportStrategyInterface
    {
        return match ($post_status) {
            1 => new OrderReport($orders),
            2 => new DetailedOrderReport($orders),
            3 => new PaymentReport($orders),
            4 => new InterviewOrderReport($orders),
            5 => new WorkerReport($orders),
            6 => new InterviewDetailsReport($orders),
            7 => new AcceptanceReport($orders),
            8 => new RejectionReport($orders),
            9 => new ContractReport($orders),

            default => throw new \InvalidArgumentException("نوع التقرير غير مدعوم: {$post_status}"),
        };
    }
}