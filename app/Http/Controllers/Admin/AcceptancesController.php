<?php 

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Acceptance;
use App\Models\AcceptanceArray;
use App\Models\InterviewWorker;
use Illuminate\Http\Request;

class AcceptancesController extends Controller 
{
    public function __construct()
    {
        $this->middleware('permission:Accepteds', ['only' => ['index']]);
        $this->middleware('permission:Back Accepted', ['only' => ['edit', 'update']]);
    }

    /**
     * عرض قائمة المقبولين.
     */
    public function index()
    {

        $acceptances =  Acceptance::whereHas('order', function ($query)  {
            $query->where('order_status_id', 1);
            }) ->with([
                'order:id,serial_number,client_nationality,client_id',
                'order.client:id,client_name,company'
            ])->paginate(10);


        return view('pages.acceptances.index', compact('acceptances'));
    }

    /**
     * عرض نموذج تعديل القبول.
     */
    public function edit($id)
    {
        $acceptances = Acceptance::findOrFail($id);
        $workers = AcceptanceArray::where('acceptance_id', $id)->get();

        return view('pages.acceptances.edit', compact('acceptances', 'workers'));
    }

    /**
     * تحديث بيانات القبول.
     */
    public function update(Request $request, $id)
    {
        $acceptance = Acceptance::findOrFail($id);

        if (!empty($request->worker_id)) {
            foreach ($request->worker_id as $index => $workerId) {
                if ($request->rating_status[$index] == 1) {
                    $array = AcceptanceArray::where('worker_id', $workerId)->first();

                    if ($array) {
                        InterviewWorker::create([
                            'interview_id' => $array->interview_id,
                            'worker_id'    => $workerId,
                            'order_id'     => $array->order_id,
                            'notes'        => '',
                        ]);

                        $array->delete();
                    }
                }
            }

            toastr()->success(trans('pages/acceptances/message.message_create_success'));
            return redirect()->route('acceptances.index');
        }

        return redirect()->back()->withErrors('خـطـأ فـي الـبـيـانـات');
    }

    /**
     * حذف القبول.
     */
    public function destroy($id)
    {
        //
    }
}
