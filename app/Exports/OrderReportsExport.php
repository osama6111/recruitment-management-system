<?php

namespace App\Exports;

use App\Exports\Factories\ExportFactory;
use App\Exports\Factories\ReportExportFactory;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Collection;
// use App\Exports\Factories\ReportExportFactory;


class OrderReportsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $orders;

    protected $exportStrategy;

    public function __construct(Builder $orders, $post_status)
    {
        $this->orders = $orders->get();
        $this ->exportStrategy = ExportFactory::create($post_status, $orders);
    }

    public function collection()
    {
        return $this->orders;
    }

    public function headings(): array
    {
        return $this->exportStrategy->headings();

    }
    private function formatCurrency($amount)
    {
        return number_format($amount ?? 0, 2);
    }

    public function map($order): array
    {
        return $this->exportStrategy->map($order);
    }

}
