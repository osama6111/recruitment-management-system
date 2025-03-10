<?php 

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\pages\EmploymentContractRequest;
use App\Models\Acceptance;
use App\Models\AcceptanceArray;
use App\Models\Contract;
use App\Models\Worker;
use Date;
use DateTime;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date as FacadesDate;
use Illuminate\Support\Facades\Log;

class EmploymentContractsController extends Controller 
{

  /**
   * Display a listing of the resource.
   *
   * @return Response
   */
  public function index()
  {

    $acceptances = Acceptance::paginate(10);

    return view('pages.employmentcontracts.index', compact('acceptances'));
  }

  /**
   * Show the form for creating a new resource.
   *
   * @return Response
   */
  public function create()
  {
    
  }

  /**
   * Store a newly created resource in storage.
   *
   * @return Response
   */
  public function store(Request $request)
  {
    
  }

  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * @return Response
   */
  public function show($id)
  {
    
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return Response
   */
  public function edit($id)
  {
    $acceptances = Acceptance::find($id);
    $workers = AcceptanceArray::where('acceptance_id', $id)->get();

    return view('pages.employmentcontracts.edit', compact('acceptances', 'workers'));
    
    
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  int  $id
   * @return Response
   */

   public function update(EmploymentContractRequest $request, $id)
{  
    $acceptance = Acceptance::findOrFail($id);


    foreach ($request->contracts as $worker_id => $contractData) 
    {        
        // التحقق من أن جميع القيم مطلوبة وعدم ترك أي منها فارغًا
        if (null == $contractData['contract_date'] || 
            null == $contractData['c_year'] || 
            null == $contractData['c_month'] || 
            null == $contractData['c_day'] || 
            null == $contractData['contract_salary']) 
        {
            continue; // تخطي هذا العامل إذا كان هناك أي قيمة مفقودة
        }



        // البحث عن العامل في جدول AcceptanceArray
        $array = AcceptanceArray::where('acceptance_id', $acceptance->id)
                                ->where('worker_id', $contractData['worker_id'])
                                ->first();

        
        if (!$array) {
            continue; // تخطي هذا العامل إذا لم نجد معلوماته
        }

        try {
            // حساب تاريخ نهاية العقد
            if (method_exists($this, 'calculateContractEndDate')) {
                $end_contract_date = $this->calculateContractEndDate(
                    $contractData['c_year'],
                    $contractData['c_month'],
                    $contractData['c_day'],
                    $contractData['contract_date']
                );
            } else {
                throw new Exception("Method calculateContractEndDate does not exist.");
            }

            // إنشاء العقد الجديد
            $contract = Contract::create([
                'rating_id'       => $acceptance->rating_id,
                'order_id'        => $acceptance->order_id,
                'interview_id'    => $array->interview_id,
                'worker_id'       => $worker_id,
                'contract_date'   => $contractData['contract_date'],
                'contract_end'    => $end_contract_date,
                'contract_salary' => $contractData['contract_salary'],
                'c_year'          => $contractData['c_year'],
                'c_month'         => $contractData['c_month'],
                'c_day'           => $contractData['c_day'],
                'contract_status' => 0,
            ]);

            if ($contract) {
                // تحديث حالة العامل إلى "تم التوظيف"
                Worker::where('id', $worker_id)->update(['worker_status' => 2]);

                // حذف السجل من `AcceptanceArray`
                $array->delete();
            }

        } catch (Exception $e) {
            Log::error('Error in updating contract: ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    toastr()->success(trans('pages/employmentcontracts/message.message_create_success'));
    return redirect()->route('employmentcontracts.index');
}


//    public function update(EmploymentContractRequest $request, $id)
//    {  
//        $acceptance = Acceptance::findOrFail($id);

//        foreach ($request->contracts as $worker_id => $contractData) 
//        {        
//            // التحقق من أن جميع الحقول مكتملة للعامل المحدد
//            if (null == $contractData['contract_date'] || null == $contractData['c_year'] || null == $contractData['c_month'] || null == $contractData['c_day'] || null == $contractData['contract_salary']) 
//            {
//                continue;
//            }

//            $array = AcceptanceArray::where('acceptance_id', $acceptance->id)
//                                    ->where('worker_id', $worker_id)
//                                    ->first();
   
//            if (!$array) {
//                continue; // تخطي هذا العامل إذا لم نجد معلوماته
//            }
   


//            // حساب تاريخ نهاية العقد
//            $end_contract_date = static::calculateContractEndDate(
//                $contractData['c_year'],
//                $contractData['c_month'],
//                $contractData['c_day'],
//                $contractData['contract_date']
//            );
   
//            try {
//                $contract = new Contract();
//                $contract->rating_id = $acceptance->rating_id;
//                $contract->order_id = $acceptance->order_id;
//                $contract->interview_id = $array->interview_id;
//                $contract->worker_id = $worker_id;
//                $contract->contract_date = $contractData['contract_date'];
//                $contract->contract_end = $end_contract_date;
//                $contract->contract_salary = $contractData['contract_salary'];
//                $contract->c_year = $contractData['c_year'];
//                $contract->c_month = $contractData['c_month'];
//                $contract->c_day = $contractData['c_day'];
//                $contract->contract_status = 0;


   
//                if ($contract->save()) 
//                {
//                    // تحديث حالة العامل إلى "تم التوظيف"
//                    Worker::where('id', $worker_id)->update(['worker_status' => '2']);
   
//                    // حذف السجل من `AcceptanceArray`
//                    $array->delete();
//                }
//            } catch (Exception $e) {
//                return redirect()->back()->withErrors(['error' => $e->getMessage()]);
//            }
//        }
   
//        toastr()->success(trans('pages/employmentcontracts/message.message_create_success'));
//        return redirect()->route('employmentcontracts.index');
//    }
   


  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return Response
   */
  public function destroy($id)
  {
    
  }


  public static function calculateContractEndDate($year, $month, $day, $contract_date) {
    // التحقق من أن جميع القيم غير فارغة

    // if (false !== $year || false !== $month || false !== $day || false !== $contract_date)
    // {
    //     return false; // إرجاع false إذا كانت أي قيمة فارغة
    // }
    // تحويل `contract_date` إلى كائن DateTime
    $startDate = new DateTime($contract_date);

    // إضافة السنوات والأشهر والأيام إلى تاريخ البداية
    $startDate->modify("+{$year} years");
    $startDate->modify("+{$month} months");
    $startDate->modify("+{$day} days");

    // إرجاع تاريخ النهاية بصيغة `Y-m-d`
    return $startDate->format('Y-m-d');
}
  
}

?>