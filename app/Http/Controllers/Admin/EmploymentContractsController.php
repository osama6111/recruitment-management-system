<?php 

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pages\EmploymentContractRequest;
use App\Models\Acceptance;
use App\Models\AcceptanceArray;
use App\Models\Contract;
use App\Models\Worker;
use DateTime;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EmploymentContractsController extends Controller 
{
    public function __construct()
    {
        $this->middleware('permission:Employment Contracts', ['only' => ['index']]);
        $this->middleware('permission:Edit Employment Contracts', ['only' => ['edit', 'update']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $acceptances =  Acceptance::whereHas('order', function ($query)  {
            $query->where('order_status_id', 1);
            }) ->with([
                'order:id,serial_number,client_id',
                'order.client:id,client_name,company'
            ])->paginate(10);
    
        return view('pages.employmentcontracts.index', compact('acceptances'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        $acceptances = Acceptance::findOrFail($id);
        $workers = AcceptanceArray::where('acceptance_id', $id)->get();

        return view('pages.employmentcontracts.edit', compact('acceptances', 'workers'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  EmploymentContractRequest  $request
     * @param  int  $id
     * @return Response
     */
    public function update(EmploymentContractRequest $request, $id)
    {  
        $acceptance = Acceptance::findOrFail($id);
        
        $array = AcceptanceArray::where('acceptance_id', $acceptance->id)
                                ->where('worker_id', $request->worker_id)
                                ->firstOrFail();

        try {
            $end_contract_date = $this->calculateContractEndDate(
                $request->c_year,
                $request->c_month,
                $request->c_day,
                $request->contract_date
            );

            $contract = Contract::create([
                'rating_id'       => $acceptance->rating_id,
                'order_id'        => $acceptance->order_id,
                'interview_id'    => $array->interview_id,
                'worker_id'       => $request->worker_id,
                'contract_date'   => $request->contract_date,
                'contract_end'    => $end_contract_date,
                'contract_salary' => $request->contract_salary,
                'c_year'          => $request->c_year,
                'c_month'         => $request->c_month,
                'c_day'           => $request->c_day,
                'contract_status' => 0,
            ]);

            if ($contract) {
                Worker::where('id', $request->worker_id)->update(['worker_status' => 2]);
                $array->delete();
            }
        } catch (Exception $e) {
            Log::error('Error in updating contract: ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    
        toastr()->success(trans('pages/employmentcontracts/message.message_create_success'));
        return redirect()->route('employmentcontracts.index');
    }

    /**
     * Calculate the contract end date.
     *
     * @param  int  $year
     * @param  int  $month
     * @param  int  $day
     * @param  string  $contract_date
     * @return string
     */
    public static function calculateContractEndDate($year, $month, $day, $contract_date)
    {
        $startDate = new DateTime($contract_date);
        $startDate->modify("+{$year} years");
        $startDate->modify("+{$month} months");
        $startDate->modify("+{$day} days");

        return $startDate->format('Y-m-d');
    }
}

?>