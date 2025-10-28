<?php 

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InterviewWorker;
use App\Models\Rejection;
use App\Models\RejectionArray;
use Illuminate\Http\Request;

class RejectionsController extends Controller 
{
    public function __construct()
    {
        $this->middleware('permission:Rejecteds', ['only' => ['index']]);
        $this->middleware('permission:Back Rejected', ['only' => ['edit', 'update']]);
    }

    /**
     * عرض قائمة المرفوضين.
     */
    public function index()
    {

        $rejections =  Rejection::whereHas('order', function ($query)  {
            $query->where('order_status_id', 1);
            }) ->with([
                'order:id,serial_number,client_id',
                'order.client:id,client_name,company'
            ])->paginate(10);

        return view('pages.rejections.index', compact('rejections'));
    }

    /**
     * عرض نموذج تعديل الرفض.
     */
    public function edit($id)
    {
        $rejection = Rejection::findOrFail($id);
        $workers = RejectionArray::where('rejection_id', $id)->get();

        return view('pages.rejections.edit', compact('rejection', 'workers'));
    }

    /**
     * تحديث بيانات الرفض.
     */
    public function update(Request $request, $id)
    {
        $rejection = Rejection::findOrFail($id);

        if (!empty($request->worker_id)) {
            foreach ($request->worker_id as $index => $workerId) {
                if ($request->rating_status[$index] == 1) {
                    $array = RejectionArray::where('worker_id', $workerId)->first();

                    if ($array) {
                        $interviewWorker = new InterviewWorker([
                            'interview_id' => $array->interview_id,
                            'worker_id'    => $workerId,
                            'order_id'     => $array->order_id,
                            'notes'        => '',
                        ]);

                        if ($interviewWorker->save()) {
                            $array->delete();
                        }
                    }
                }
            }

            toastr()->success(trans('pages/rejections/message.message_create_success'));
            return redirect()->route('rejections.index');
        }

        return redirect()->back()->withErrors('خـطـأ فـي الـبـيـانـات');
    }

    /**
     * حذف الرفض.
     */
    public function destroy($id)
    {
        //
    }
}
