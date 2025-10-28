<?php 

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pages\StoreWorkersRequest;
use App\Models\InterviewWorker;
use App\Models\Worker;
use Exception;


class WorkerContractsController extends Controller 
{

  public function index()
  {

    $Employeements = InterviewWorker::where('emplpyement_status', '=', 1)->paginate(10);
    
    return view('pages.workercontracts.index', compact('Employeements'));

  }

  public function create()
  {

    

    
  }

  
  public function store(StoreWorkersRequest $request)
  {



    
  }

  public function show($id)
  {

    
    
  }


  public function edit($id)
  {


 }


  public function update($id, StoreWorkersRequest $request)
  {


  }


  public function destroy($id)
  {
    $Employment = InterviewWorker::findOrFail($id);


  try{


      $Employment ->contract_price = 0.00;
      $Employment ->contract_expire =  '0000-00-00';
      $Employment ->contract_created =  '0000-00-00';
      $Employment ->emplpyement_status = 0;

      if($Employment ->save())
      {
        $worker = Worker::findOrFail($Employment ->worker_id);

        $worker ->worker_status = 1;
        $worker ->save();
        toastr()->success('تـم حـذف عـمـلـيـة الـتـعـاقـد بـنـجـاح');
        return redirect()->route('workercontracts.index');      
      }

    
  } catch(Exception $e)
  { 
    return redirect()->back()->withErrors(['error', $e->getMessage()]);
  }
  }
  
}

?>