<?php 

namespace App\Http\Controllers\Admin;

use App\Exports\Factories\ReportExportFactory;
use App\Http\Controllers\Controller;
use App\Models\OrderStatus;
use App\Models\ResidenceStatus;
use App\Repository\Order\OrderRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class ReportsController extends Controller 
{
    protected $orderRepo;

    // الدوال المسموح باستدعائها عبر __call()
    private $allowedMethods = [
        'order', 'orderdetails', 'orderpayments', 'interviewreport', 
        'workerrport', 'interviewredetailsport', 'acceptancereport', 
        'rejectionreport', 'contractreport',
        'ordertoaxcel', 'orderdetailstoaxcel', 'orderpaymentstoaxcel', 
        'interviewreporttoaxcel', 'workerrporttoaxcel', 'interviewredetailsporttoaxcel', 
        'acceptancereporttoaxcel', 'rejectionreporttoaxcel', 'contractreporttoaxcel'
    ];

    public function __construct(OrderRepositoryInterface $orderRepo)
    {
        $this->orderRepo = $orderRepo;
    }

    /**
     * التعامل مع الدوال غير الموجودة بطريقة آمنة
     */
    public function __call($method, $arguments)
    {
        // التحقق إذا كانت الدالة ضمن القائمة البيضاء
        if (!in_array($method, $this->allowedMethods)) {
            Log::warning("Unauthorized method attempt: {$method}", [
                'user_id' => auth()->id(),
                'ip' => request()->ip()
            ]);
            abort(403, "Unauthorized action: {$method}");
        }

        // تنفيذ الدالة إذا كانت موجودة في الكلاس
        if (method_exists($this, $method)) {
            return call_user_func_array([$this, $method], $arguments);
        }

        // تسجيل محاولة استدعاء دالة غير موجودة
        Log::error("Attempt to call non-existing method: {$method}", [
            'user_id' => auth()->id(),
            'ip' => request()->ip()
        ]);
        abort(404, "Method not found: {$method}");
    }

    /**
     * عرض التقارير بناءً على الحالة
     */
    private function getFilteredOrders(Request $request, int $post_status)
    {
        return $this->orderRepo->getReportFilteredOrders(
            $post_status,
            $request->client_name ?? null,
            $request->serial_number ?? null,
            $request->status ?? null,
            $request->from_date ?? null,
            $request->to_date ?? null, 
            $request->worker_name ?? null, 
            $request->residence_num ?? null, 
            $request->nationality ?? null, 
            $request->postion ?? null, 
            $request->residence_status_id ?? null, 
            $request->worker_status ?? null, 
            $request->interview_serial_number ?? null,
            $request->end_date_status ?? null
        );
    }

    /**
     * دالة عامة لعرض التقارير
     */
    private function renderReportView(Request $request, int $post_status, string $view)
    {
        $reports = $this->getFilteredOrders($request, $post_status)->paginate(10);

        if ($request->ajax()) {
            return response()->json($reports);
        }

        $orderStatus = $post_status == 5 ? 
            ResidenceStatus::all() : 
            OrderStatus::all();

        return view($view, compact('reports', 'orderStatus'));
    }

    /**
     * دالة عامة لتصدير التقارير إلى Excel
     */
    private function exportReportToExcel(Request $request, int $post_status, string $fileName)
    {
        $orders = $this->getFilteredOrders($request, $post_status);
        return Excel::download(ReportExportFactory::create($orders, $post_status), $fileName);
    }

    
    // 📝 تعريف الدوال المسموح بها لعرض التقارير
    public function order(Request $request) { return $this->renderReportView($request, 1, 'pages.reports.order'); }
    public function orderdetails(Request $request) { return $this->renderReportView($request, 2, 'pages.reports.orderdetails'); }
    public function orderpayments(Request $request) { return $this->renderReportView($request, 3, 'pages.reports.orderpayments'); }
    public function interviewreport(Request $request) { return $this->renderReportView($request, 4, 'pages.reports.interviewreport'); }
    public function workerrport(Request $request) { return $this->renderReportView($request, 5, 'pages.reports.workerrport'); }
    public function interviewredetailsport(Request $request) { return $this->renderReportView($request, 6, 'pages.reports.interviewredetailsport'); }
    public function acceptancereport(Request $request) { return $this->renderReportView($request, 7, 'pages.reports.acceptancereport'); }
    public function rejectionreport(Request $request) { return $this->renderReportView($request, 8, 'pages.reports.rejectionreport'); }
    public function contractreport(Request $request) { return $this->renderReportView($request, 9, 'pages.reports.contractreport'); }

    // 📝 تعريف الدوال المسموح بها لتصدير التقارير إلى Excel
    public function ordertoaxcel(Request $request) { return $this->exportReportToExcel($request, 1, 'order_report.xlsx'); }
    public function orderdetailstoaxcel(Request $request) { return $this->exportReportToExcel($request, 2, 'order_details.xlsx'); }
    public function orderpaymentstoaxcel(Request $request) { return $this->exportReportToExcel($request, 3, 'order_payments.xlsx'); }
    public function interviewreporttoaxcel(Request $request) { return $this->exportReportToExcel($request, 4, 'interview_report.xlsx'); }
    public function workerrporttoaxcel(Request $request) { return $this->exportReportToExcel($request, 5, 'worker_report.xlsx'); }
    public function interviewredetailsporttoaxcel(Request $request) { return $this->exportReportToExcel($request, 6, 'interview_details_report.xlsx'); }
    public function acceptancereporttoaxcel(Request $request) { return $this->exportReportToExcel($request, 7, 'acceptance_report.xlsx'); }
    public function rejectionreporttoaxcel(Request $request) { return $this->exportReportToExcel($request, 8, 'rejection_report.xlsx'); }
    public function contractreporttoaxcel(Request $request) { return $this->exportReportToExcel($request, 9, 'contract_report.xlsx'); }
}

?>

