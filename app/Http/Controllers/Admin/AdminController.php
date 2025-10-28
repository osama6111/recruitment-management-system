<?php 

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderPayment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index()
    {
        $contract = Contract::latest()->take(5)->get();

        $pending = Order::pending()->count();
        $complete = Order::complete()->count();
        $cancel = Order::cancel()->count();

        $pending_d = Order::pending()->get();
        $complete_d = Order::complete()->get();
        $cancel_d = Order::cancel()->get();

        $lastPayments = OrderPayment::with(['order', 'client'])
            ->latest() // Sort from newest to oldest
            ->take(5)  // Fetch the last 5 only
            ->get();

        // Fetch order data for each month
        $months = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];

        // Create the chart
        $chartjs = app()->chartjs
            ->name('lineChartTest')
            ->type('line')
            ->size(['width' => 600, 'height' => 300]) // Optimize size
            ->labels($months) // Use month names instead of static text
            ->datasets([
                [
                    "label" => "Completed",
                    'backgroundColor' => "rgba(37, 184, 153, 0.2)",
                    'borderColor' => "rgba(37, 184, 153, 1)",
                    'pointBorderColor' => "rgba(37, 184, 153, 1)",
                    'pointBackgroundColor' => "#25b899",
                    'pointHoverBackgroundColor' => "#fff",
                    'pointHoverBorderColor' => "rgba(37, 184, 153, 1)",
                    'tension' => 0.4, // Make the line smoother
                    'data' => $complete_d, // Completed orders data
                ],
                [
                    "label" => "Pending",
                    'backgroundColor' => "rgba(255, 193, 7, 0.2)",
                    'borderColor' => "rgba(255, 193, 7, 1)",
                    'pointBorderColor' => "rgba(255, 193, 7, 1)",
                    'pointBackgroundColor' => "#ffc107",
                    'pointHoverBackgroundColor' => "#fff",
                    'pointHoverBorderColor' => "rgba(255, 193, 7, 1)",
                    'tension' => 0.4,
                    'data' => $pending_d, // Pending orders data
                ],
                [
                    "label" => "Refunded",
                    'backgroundColor' => "rgba(244, 67, 54, 0.2)",
                    'borderColor' => "rgba(244, 67, 54, 1)",
                    'pointBorderColor' => "rgba(244, 67, 54, 1)",
                    'pointBackgroundColor' => "#f44336",
                    'pointHoverBackgroundColor' => "#fff",
                    'pointHoverBorderColor' => "rgba(244, 67, 54, 1)",
                    'tension' => 0.4,
                    'data' => $cancel_d, // Refunded orders data
                ]
            ])
            ->options([
                'responsive' => true,
                'maintainAspectRatio' => false,
                'plugins' => [
                    'tooltip' => ['enabled' => true], // Enable tooltips on hover
                    'legend' => ['display' => true, 'position' => 'top'], // Improve legend position
                ],
                'scales' => [
                    'y' => [
                        'beginAtZero' => true, // Start scale from zero
                        'title' => ['display' => true, 'text' => 'Number of Orders'], // Add Y-axis title
                    ],
                    'x' => [
                        'title' => ['display' => true, 'text' => 'Months'], // Add X-axis title
                    ],
                ],
            ]);

        $lastSixMonths = Carbon::now()->subMonths(6);

        // Fetch completed and refunded orders in the last 6 months
        $completeOrders = Order::complete()->where('created_at', '>=', $lastSixMonths)->count();
        $cancelOrders = Order::cancel()->where('created_at', '>=', $lastSixMonths)->count();

        $completepaymentOrders = OrderPayment::where('created_at', '>=', $lastSixMonths)->sum('price');
        $remainingpaymentOrders = OrderDetail::where('created_at', '>=', $lastSixMonths)->sum('order_salary_total') - $completepaymentOrders;

        $piechartjs = app()->chartjs
            ->name('pieChartOrders')
            ->type('pie')
            ->size(['width' => 400, 'height' => 200])
            ->labels(['Completed', 'Refunded'])
            ->datasets([
                [
                    'backgroundColor' => ['#2ecc71', '#e74c3c'], // Green for completed, red for refunded
                    'hoverBackgroundColor' => ['#27ae60', '#c0392b'],
                    'data' => [$completeOrders, $cancelOrders]
                ]
            ])
            ->options([]);

        return view('dashboard', compact(
            'chartjs',
            'piechartjs',
            'complete',
            'pending',
            'cancel',
            'lastPayments',
            'completepaymentOrders',
            'remainingpaymentOrders',
            'contract'
        ));
    }

    public function dash()
    {
        // Fetch order data by month
        $months = collect(range(1, 12))->map(function ($month) {
            return Carbon::create(null, $month, 1)->format('M'); // Extract month name (Jan, Feb,...)
        });

        // Categorize orders by status
        $statuses = [
            'Completed' => 'completed',
            'Pending' => 'stopped',
            'Refunded' => 'refunded'
        ];

        $data = [];

        foreach ($statuses as $label => $status) {
            $data[$label] = Order::where('status', $status)
                ->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
                ->groupBy('month')
                ->pluck('count', 'month')
                ->toArray();
        }

        return view('dashboard.orders', compact('months', 'data'));
    }
}
