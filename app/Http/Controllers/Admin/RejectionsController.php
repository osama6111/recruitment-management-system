<?php 

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InterviewWorker;
use App\Models\Rejection;
use App\Models\RejectionArray;
use Illuminate\Http\Request;

class RejectionsController extends Controller 
{

  /**
   * Display a listing of the resource.
   *
   * @return Response
   */
  public function index()
  {
    
    
      $rejections = Rejection::paginate(10);
    
      return view('pages.rejections.index', compact('rejections'));
    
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

    $rejections = Rejection::find($id);
    $workers = RejectionArray::where('rejection_id', $id)->get();

    return view('pages.rejections.edit', compact('rejections', 'workers'));
    
    
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  int  $id
   * @return Response
   */
  public function update(Request $request ,$id)
  {
    $rejections = Rejection::findOrFail($id);

    if(!empty($request ->worker_id))
    {
      for ( $i = 0, $ii = count($request ->worker_id); $i < $ii; $i++ )
      {
        if($request ->rating_status[$i] == 1)
        {
            $arrays = RejectionArray::where('worker_id', $request ->worker_id[$i])->first();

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
      toastr()->success(trans('pages/rejections/message.message_create_success'));
      return redirect()->route('rejections.index');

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