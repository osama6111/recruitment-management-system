<?php 


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Acceptance;
use App\Models\AcceptanceArray;
use App\Models\InterviewWorker;
use App\Models\Rating;
use App\Models\RatingArray;
use App\Models\Rejection;
use App\Models\RejectionArray;
use App\Models\Worker;
use App\Repository\RatingRepositoryInterface;
use Illuminate\Http\Request;

class RatingsController extends Controller 
{

  
  public $Rating;

  public function __construct(RatingRepositoryInterface $rating)
  {
    $this ->Rating = $rating;
  }

  /**
   * Display a listing of the resource.
   *
   * @return Response
   */
  public function index()
  {
    $ratings = $this ->Rating ->allRatings();

    return view('pages.ratings.index', compact('ratings'));
    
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

    $ratings = $this ->Rating ->RatingById($id);

    $workers = InterviewWorker::where('order_id', $ratings ->order_id)->get();

    // return $workers;
    return view('pages.ratings.edit', compact('ratings', 'workers'));
    
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  int  $id
   * @return Response
   */
  public function update(Request $request, $id)
  {

    $ratings = Rating::findOrFail($id);


    if(!empty($request ->worker_id))
    {
      for ( $i = 0, $ii = count($request ->worker_id); $i < $ii; $i++ )
      {
        if($request ->rating_status[$i] == 2)
        {
            $accepts = Acceptance::where('order_id', $ratings ->order_id)->first();
            $InterviewWorker = InterviewWorker::
            where('order_id', $ratings->order_id)
            ->where('worker_id', $request->worker_id[$i])
            ->first();

            $arrays = new AcceptanceArray();

            $arrays ->acceptance_id = $accepts ->id;
            $arrays ->order_id = $InterviewWorker ->order_id;
            $arrays ->interview_id = $InterviewWorker ->interview_id;
            $arrays ->worker_id = $request ->worker_id[$i];

            if($arrays ->save())
            {
                $InterviewWorker ->delete();
            }
        }

        elseif($request ->rating_status[$i] == 3)
        {
            $InterviewWorker = InterviewWorker::where('worker_id', $request ->worker_id[$i])
            ->where('order_id', $ratings ->order_id)
            ->first();

            $rejaction = Rejection::where('order_id', $ratings ->order_id)->first();

            $arrays = new RejectionArray();

            $arrays ->rejection_id = $rejaction ->id;
            $arrays ->order_id = $InterviewWorker ->order_id;
            $arrays ->interview_id = $InterviewWorker ->interview_id;
            $arrays ->worker_id = $request ->worker_id[$i];

            if($arrays ->save())
            {
              $InterviewWorker ->delete();
            }
        }
      }
      toastr()->success(trans('pages/orders/message.message_create_success'));
      return redirect()->route('orders.index');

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