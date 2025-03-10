<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\pages\StoreInterviewRequest;
use App\Models\Interview;
use App\Models\InterviewAccept;
use App\Models\InterviewReject;
use App\Models\InterviewWorker;
use App\Models\Location;
use App\Models\Nationality;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Postion;
use App\Models\Worker;
use App\Repository\InterviewRepositoryInterface;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InterviewsController extends Controller
{

    public $Interview;

    public function __construct(InterviewRepositoryInterface $interview)
    {

      $this ->Interview = $interview;

    }
    public function index()
    {
        $interviews = $this ->Interview->getInterviews();

        $interviewIds = Interview::pluck('id')->toArray();

        // $interviewWorkersCount = InterviewWorker::whereIn('interview_id', $interviewIds)->where('accepts_status', '=', 1)->count();
        
        $interviewWorkersCount = 0;
        $locations = Location::all();

        $workers = Worker::all();
      
        return view('pages.interviews.index', compact('interviews', 'locations', 'interviewWorkersCount','workers'));
  
    }

    public function create(Request $request)
    {
        $locations = Location::all();

        $orders = Order::all();
        $workers = Worker::all();

        $list_ids = [];
        
        return view('pages.interviews.create', compact('locations', 'orders', 'workers', 'list_ids'));
  
    }

    public function worker_list(Request $request, $interview_id)
    {   
        $interviews = $this ->Interview->getInterviewByPk($interview_id);

        $Employeed_contract = $this ->Interview->getNotAvilableWorkersIds();

        $avilable_workers = $this ->Interview->getAvilableWorkersIds();

        $all_workers_in_this_order_interview_ids = $this ->Interview->getAllWorkerIdsInIThisOrder($interviews ->order_id);

        $Remove_this = array_merge($Employeed_contract, $all_workers_in_this_order_interview_ids);

        $detils = $this ->Interview->getOrderDetails($interviews ->order_id);

        $list_ids = $this ->Interview->getAllWorkerIdsInIThisInterview($interviews ->id);

        
        $workers = Worker::whereNotIn('id', $Remove_this)->get();
   
        return view('pages.interviews.worker_list', compact( 'interviews', 'list_ids', 'workers', 'detils'));
    }


    public function add_worker_list(Request $request, $interview_id)
    {           

            $interview = $this ->Interview->getInterviewByPk($interview_id);

            $getAllEmployeementIdsFromIntervireWorker = $this ->Interview->getAllEmployeementIdsFromIntervireWorker($interview);

            $getAllEvaluateIdsFromInterviewWorker = $this ->Interview->getAllEvaluateIdsFromInterviewWorker($interview_id);
        
            $request ->worker_id == false ? $worker_id = [] : $worker_id = $request ->worker_id;

            $Dont_remove_this = array_merge($getAllEvaluateIdsFromInterviewWorker, $getAllEmployeementIdsFromIntervireWorker);

            $InterviewWorker = InterviewWorker::whereNotIn('worker_id', $Dont_remove_this)->where('interview_id', '=', $interview_id)->get();

            if(!empty($InterviewWorker))
            {
                foreach($InterviewWorker as $list)
                {
                    $list ->delete();
                }
            }

            
            if(!empty($request ->worker_id))
            {    
                try
                {
                    for ( $i = 0, $ii = count($request ->worker_id); $i < $ii; $i++ )
                    {
                        if(!in_array($request ->worker_id[$i], $Dont_remove_this))
                        {
                            $interview_Workers = new InterviewWorker();
            
                            $interview_Workers ->interview_id = $request ->interview_id[$i];
                            $interview_Workers ->order_id = $interview ->order_id;
                            $interview_Workers ->worker_id = $request ->worker_id[$i];
        
                            $interview_Workers ->save();

                        }
        
                    }

                    Order::handelOrderStatus($interview ->order_id);
          
                    toastr()->success(  'تـم حـفـظ الـعـمـال للمـقـابـلـة بـنـجـاح' );
                    return redirect()->route('interviews.index');
                }
                catch(Exception $e)
                { 
                    return redirect()->back()->withErrors(['error', $e->getMessage()]);
                }

            }

            toastr()->success(  'تـم حـفـظ الـعـمـال للمـقـابـلـة بـنـجـاح' );
            return redirect()->route('interviews.index');
  
    }

    public function worker_evaluation_list(Request $request, $interview_id)
    {   
        $worker_lists = InterviewWorker::where('interview_id', '=', $interview_id)->paginate(10);

        $interviews = Interview::where('id', '=', $interview_id)->first();

        return view('pages.interviews.worker_evaluation_list', compact('worker_lists', 'interviews'));
    
    }

    public function add_worker_evaluation_list(Request $request, $interview_id)
    { 
        $interview = Interview::where('id', '=', $interview_id)->first();

        $InterviewWorker = InterviewWorker::where('interview_id', '=', $interview_id)->where('emplpyement_status', '<>', 1)->get();
    
        if(!empty($InterviewWorker))
        {
            foreach($InterviewWorker as $list)
            {
                $list ->accepts_status = 0;
                $list ->notes = '';
    
                $list ->save();            
            }
        }
        
        if($request ->worker_id != null)
        {
            if($request ->post('worker_id'))
            {
                $accepts = InterviewWorker::whereIn('worker_id', $request ->worker_id)->get();
    
                try
                {
                    if(!empty($accepts))
                    {
                        $chek = [];
    
                        foreach($accepts as $accept)
                        {
    
                            for ( $i = 0, $ii = count($request ->worker_id); $i < $ii; $i++ )
                            {
                                $accept ->accepts_status = '1';
                                $accept ->notes = $request ->notes[$i] == null ? '...' : $request ->notes[$i];
                
                                $accept ->save();
    
                                $chek[] = $accept;
    
                                break;
                            }
    
                        }
    
                    }
    
                    Order::handelOrderStatus($interview ->order_id);
                    toastr()->success(  'تـم تـقـيـيـم الـعـمـال  بـنـجـاح' );
                    return redirect()->route('interviews.index');
                }
                catch(Exception $e)
                { 
                    return redirect()->back()->withErrors(['error', $e->getMessage()]);
                }
            }

        }

        toastr()->success(  'تـم تـقـيـيـم الـعـمـال  بـنـجـاح' );
        return redirect()->route('interviews.index');





    }
    public function store(StoreInterviewRequest $request)
    {

  
        $InterView = new Interview();
        $InterView ->order_id = $request ->order_id;
        $InterView ->date_day = $request ->date_day;
        $InterView ->time_day = $request ->time_day;
        $InterView ->location_id = $request ->location_id;
        $InterView ->interview_type = $request ->interview_type;
        $InterView ->interview_status_id = 1;

        try{
  
            if($InterView ->save())
            {
                if($request ->worker_id)
                {        
                    for ( $i = 0, $ii = count($request ->worker_id); $i < $ii; $i++ )
                    {
                        $interview_Workers = new InterviewWorker();
        
                        $interview_Workers ->interview_id = $InterView ->id;
                        $interview_Workers ->order_id = $request ->order_id;
                        $interview_Workers ->worker_id = $request ->worker_id[$i];
        
                        $interview_Workers ->save();
                        
                    }
                }
            
                toastr()->success(' تـم انـشـاء مـقـابـلة  ');
                return redirect()->route('interviews.index');
            }
            else
            {
              toastr()->error('خـطـا في انـشـاء مـقـابـلـة  ');
              return redirect()->back();
            }
      
          } catch(Exception $e)
          { 
            return redirect()->back()->withErrors(['error', $e->getMessage()]);
          }
    }

    public function interview_close(Request $request, $interview_id)
    {   
        $interviews = Interview::where('id', '=', $interview_id)->first();

        $interviews ->close_status = 1;
        $interviews ->interview_status_id  = 2;

        try
        {
            if($interviews ->save())
            {
                Order::handelOrderStatus($interviews ->order_id);

                toastr()->success(  'تـم قـفـل الـمـقـابـلة بـنـجـاح   ' );
                return redirect()->route('interviews.index');
            }
        }
        catch(Exception $e)
        { 
            return redirect()->back()->withErrors(['error', $e->getMessage()]);
        }
        
        return view('pages.interviews.index');
    }


    public function show_worker_evaluation_list(Request $request, $interview_id)
    {   
        $worker_lists = InterviewWorker::where('interview_id', '=', $interview_id)->paginate(10);

        $interviews = Interview::where('id', '=', $interview_id)->first();

        return view('pages.interviews.show_worker_evaluation_list', compact('worker_lists', 'interviews'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $interviews = Interview::findOrFail($id);

        $interview_workers = InterviewWorker::where('interview_id', '=', $id)->get();
        $locations = Location::all();

        $orders = Order::all();
        $workers = Order::getAvaliableWorkersAjax($interviews ->order_id, false);
        

        $list_ids = InterviewWorker::where('interview_id', '=', $id)->pluck('worker_id')->toArray();
        
        return view('pages.interviews.edit', compact('locations', 'orders', 'workers', 'list_ids', 'interviews', 'interview_workers'));
  
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreInterviewRequest $request, string $id)
    {

        $InterView = Interview::findOrFail($id);
        $InterView ->order_id = $request ->order_id;
        $InterView ->date_day = $request ->date_day;
        $InterView ->time_day = $request ->time_day;
        $InterView ->location_id = $request ->location_id;
        $InterView ->interview_type = $request ->interview_type;

        try{
  
            if($InterView ->save())
            {
                $interview_Workers =  InterviewWorker::where('interview_id', '=', $id)->get();

                if(!empty($interview_Workers))
                {
                    foreach($interview_Workers as $list)
                    {
                        $list ->delete();
                    }
                }
                
                if($request ->worker_id)
                {        
                    for ( $i = 0, $ii = count($request ->worker_id); $i < $ii; $i++ )
                    {
                        $interview_Workers = new InterviewWorker();
        
                        $interview_Workers ->interview_id = $InterView ->id;
                        $interview_Workers ->order_id = $request ->order_id;
                        $interview_Workers ->worker_id = $request ->worker_id[$i];
        
                        $interview_Workers ->save();
                        
                    }
                }
            
                toastr()->success(' تـم انـشـاء مـقـابـلة  ');
                return redirect()->route('interviews.index');
            }
            else
            {
              toastr()->error('خـطـا في انـشـاء مـقـابـلـة  ');
              return redirect()->back();
            }
      
          } catch(Exception $e)
          { 
            return redirect()->back()->withErrors(['error', $e->getMessage()]);
          }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
