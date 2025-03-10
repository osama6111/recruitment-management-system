<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {

        // $invoice_pay = invoice::where('status_id', 2)->count();
        // $invoice_not_pay = invoice::where('status_id', 1)->count();
        // $invoice_not_partial = invoice::where('status_id', 3)->count();


        // $chartjs = app()->chartjs
        // ->name('lineChartTest')
        // ->type('line')
        // ->size(['width' => 400, 'height' => 200])
        // ->labels(['الفواتير المدفوعه', ' الفواتير الغير مدفوعة ',' الفواتير المدفوعة جزئيا '])
        // // 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوقمبر', 'ديسمبر'
        // // 'يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو'
        // ->datasets([
        //     [
        //         "label" => " الفواتير المدفوعه ",
        //         'backgroundColor' => "rgba(37, 184, 153, 0.31)",
        //         'borderColor' => "rgba(38, 185, 154, 0.7)",
        //         "pointBorderColor" => "rgba(38, 185, 154, 0.7)",
        //         "pointBackgroundColor" => "rgba(38, 185, 154, 0.7)",
        //         "pointHoverBackgroundColor" => "#fff",
        //         "pointHoverBorderColor" => "rgba(220,220,220,1)",
        //         'data' => [$invoice_pay, $invoice_not_pay, $invoice_not_partial],
        //     ]
        // ])
        // ->options([]);


        return view('dashboard');
    }

}
