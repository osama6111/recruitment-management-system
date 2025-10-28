<?php

namespace App\Http\Controllers\Admin;

use App\DTOs\Interview\InterviewDetailsDTO;
use App\DTOs\Interview\InterviewDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pages\StoreInterviewRequest;
use App\Models\Interview;
use App\Models\InterviewWorker;
use App\Models\Order;
use App\Services\Interview\InterviewService;
use Illuminate\Http\Request;

class InterviewsController extends Controller
{

    public $interviewService;

    public function __construct(InterviewService $interview)
    {
      $this ->interviewService = $interview;

      $this->middleware('permission:Interviews', ['only' => ['index']]);
      $this->middleware('permission:Create Interview', ['only' => ['create', 'store']]);
      $this->middleware('permission:Edit Interview', ['only' => ['edit', 'update']]);
      $this->middleware('permission:Delete Interview', ['only' => ['destroy']]);

    }

    public function index()
    {


        $interviews =  Interview::whereHas('order', function ($query)  {
            $query->where('order_status_id', 1);
            }) ->with([
                'order:id,serial_number,client_nationality,worker_counter,client_id',
                'order.client:id,client_name,company'
            ])->paginate(10);





            
        return view('pages.interviews.index', compact('interviews'));
    }

    public function create(Request $request)
    {
        $orders = Order::where('order_status_id', 1)->get();


        // $old_workers = $this->isOldData() ?: []; 
        // $old_workers = json_decode(json_encode($this->isOldData())) ?: []; 


        
        return view('pages.interviews.create', compact( 'orders'));
    }

    public function store(StoreInterviewRequest $request)
    {
        $InterviewDTO = InterviewDTO::fromArray($request->validated());
        $InterviewDetailsDTO = InterviewDetailsDTO::fromArray($request->validated());

        if ($this->interviewService->createInterview($InterviewDTO, $InterviewDetailsDTO)) 
        {
            toastr()->success(trans('pages/interviews/message.message_create_success'));
            return redirect()->route('interviews.index');
        }

    }

    public function edit(string $id)
    {

        $interviews = $this ->interviewService->getInterviewsPk($id);
        $workers = Order::getAvaliableWorkersAjax($interviews ->order_id, false);
        $interview_workers = InterviewWorker::where('interview_id', '=', $id)->get();
        $orders = Order::where('order_status_id', 1)->get();


        $list_ids = InterviewWorker::where('interview_id', '=', $id)->pluck('worker_id')->toArray();
        
 


        return view('pages.interviews.edit', compact( 'orders', 'workers', 'list_ids', 'interviews', 'interview_workers'));
  
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreInterviewRequest $request, string $id)
    {

        $InterView = $this ->interviewService->getInterviewsPk($id);


        $InterviewDTO = InterviewDTO::fromArray($request->validated());
        $InterviewDetailsDTO = InterviewDetailsDTO::fromArray($request->validated());

        if ($this->interviewService->updateInterview($id, $InterviewDTO, $InterviewDetailsDTO)) 
        {
            toastr()->success(trans('pages/interviews/message.message_create_success'));
            return redirect()->route('interviews.index');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this ->interviewService->getInterviewsPk($id);

        if ($this->interviewService->destroyInterview($id)) 
        {
            toastr()->success(trans('pages/interviews/message.message_create_success'));
            return redirect()->route('interviews.index');
        }
        
    }

    public function isOldData()
    {
        // استرجاع البيانات القديمة مباشرة باستخدام `old()`، وضمان أنها مصفوفة دائمًا
        $workerIds = (array) old('worker_id', []);
        $interviewIds = (array) old('interview_id', []);
        $workerNames = (array) old('worker_name', []);
        $nationalities = (array) old('nationality', []);
        $positions = (array) old('potition', []);
        $currentSalaries = (array) old('current_salary', []);
        $askingSalaries = (array) old('asking_sallary', []);
    
        // التحقق مما إذا كان هناك أي بيانات قديمة صالحة
        if (empty($workerIds)) {
            return false;
        }
    
        // تحويل البيانات إلى كائنات منظمة لتمريرها إلى `Blade`
        return collect($workerIds)->map(function ($workerId, $index) use (
            $interviewIds, $workerNames, $nationalities, $positions, $currentSalaries, $askingSalaries
        ) {
            return [
                'worker_id' => (string) ($workerId ?? ''),  // تحويل إلى نص لتجنب الأخطاء
                'interview_id' => (string) ($interviewIds[$index] ?? ''), 
                'worker_name' => (string) ($workerNames[$index] ?? ''), 
                'nationality' => (string) ($nationalities[$index] ?? ''), 
                'potition' => (string) ($positions[$index] ?? 'غير محدد'), 
                'current_salary' => (string) ($currentSalaries[$index] ?? 'غير متوفر'),
                'asking_sallary' => (string) ($askingSalaries[$index] ?? '0.00'),
            ];
        })->values();
    }
}
