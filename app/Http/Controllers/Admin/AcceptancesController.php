<?php 

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Acceptance;
use App\Models\AcceptanceArray;
use App\Models\InterviewWorker;
use Illuminate\Http\Request;

class AcceptancesController extends Controller 
{

  /**
   * Display a listing of the resource.
   *
   * @return Response
   */
  public function index()
  {

    $acceptances = Acceptance::paginate(10);
      return view('pages.acceptances.index', compact('acceptances'));
    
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

    // return $workers;
    return view('pages.acceptances.edit', compact('acceptances', 'workers'));
    
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  int  $id
   * @return Response
   */
  public function update(Request $request ,$id)
  {

    $acceptance = Acceptance::findOrFail($id);



    if(!empty($request ->worker_id))
    {
      for ( $i = 0, $ii = count($request ->worker_id); $i < $ii; $i++ )
      {
        if($request ->rating_status[$i] == 1)
        {

            $accepts = Acceptance::where('order_id', $acceptance ->order_id)->first();
            $arrays = AcceptanceArray::where('worker_id', $request ->worker_id[$i])->first();

            $InterviewWorker = new InterviewWorker();

            $InterviewWorker ->interview_id = $arrays ->interview_id;
            $InterviewWorker ->worker_id = $request ->worker_id[$i];
            $InterviewWorker ->order_id = $arrays ->order_id;
            $InterviewWorker ->notes = '';

            if($InterviewWorker ->save())
            {
                $arrays ->delete();
            }
        }

      }
      toastr()->success(trans('pages/acceptances/message.message_create_success'));
      return redirect()->route('acceptances.index');

    }

    return redirect()->back()->withErrors('خـطـأ فـي الـبـيـانـات');
    
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return Response
   */
  public function destroy($id)
  {
    
  }
  
}

?>