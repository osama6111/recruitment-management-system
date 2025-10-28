<?php 

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Contract;
use App\Models\Worker;
use App\Models\WorkerDetail;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ContractsController extends Controller 
{

    public function __construct()
    {
      $this->middleware('permission:Contracts', ['only' => ['index']]);
      $this->middleware('permission:End Contracts', ['only' => ['edit', 'update']]);
      $this->middleware('permission:Delete Contracts', ['only' => ['destroy']]);

    }

  /**
   * Display a listing of the resource.
   *
   * @return Response
   */
  public function index()
  {


    $contracts = Contract::active()
        ->with([
            'order:id,serial_number,client_id',
            'order.client:id,client_name,company',
            'worker:id,worker_name'
            ])
        ->latest()
        ->paginate(10); 


 
    return view('pages.contracts.index', compact('contracts'));
    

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

    $contracts = Contract::findOrFail($id);

    return view('pages.contracts.edit', compact('contracts'));
    
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  int  $id
   * @return Response
   */

  
  public function update(Request $request, $id)
  {
      try {
          // جلب العقد والعامل وتفاصيل العامل
          $contract = Contract::findOrFail($id);
          $worker = Worker::findOrFail($contract->worker_id);
          $details = WorkerDetail::where('worker_id', $worker->id)->first();
  
          // تحديث تفاصيل العامل إذا كانت موجودة
          if ($details) {
              $details->update([
                  'current_salary' => $request->current_salary,
                  'asking_sallary' => $request->asking_sallary,
              ]);
          }

          // تحديث حالة العامل والعقد
          $worker->update(['worker_status' => 1]);
          $contract->update(['contract_status' => 1]);
  
          // عرض رسالة نجاح
          toastr()->success(trans('pages/contracts/message.message_create_success'));
          return redirect()->route('contracts.index');
  
      } catch (Exception $e) {
          // تسجيل الخطأ
          Log::error('Error updating contract: ' . $e->getMessage());
  
          // إرجاع المستخدم مع رسالة خطأ
          return redirect()->back()->withErrors(['error' => trans('pages/contracts/message.message_create_failed')]);
      }
  }
  

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return Response
   */
  public function destroy($id)
  {
      try {
          // جلب العقد
          $contract = Contract::findOrFail($id);
  
          // جلب العامل المرتبط بالعقد
          $worker = Worker::find($contract->worker_id);
  
          // إعادة حالة العامل إلى متاح (1) إذا كان موجودًا
          if ($worker) {
              $worker->update(['worker_status' => 1]);
          }
  
          // حذف العقد
          $contract->delete();
  
          // عرض رسالة نجاح
          toastr()->success(trans('pages/contracts/message.message_delete_success'));
          return redirect()->route('contracts.index');
  
      } catch (Exception $e) {
          // تسجيل الخطأ
          Log::error('Error deleting contract: ' . $e->getMessage());
  
          // إرجاع المستخدم مع رسالة خطأ
          return redirect()->back()->withErrors(['error' => trans('pages/contracts/message.message_delete_failed')]);
      }
  }
  
  
  
}

?>