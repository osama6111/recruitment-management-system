<?php 

namespace App\Exports\Strategies;

interface ReportExportStrategyInterface
{
    public function headings(): array;
    public function map($order): array;
}
