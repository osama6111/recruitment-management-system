<?php 

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pages\StoreRatingsRequest;
use App\Models\Acceptance;
use App\Models\AcceptanceArray;
use App\Models\InterviewWorker;
use App\Models\Rating;
use App\Models\Rejection;
use App\Models\RejectionArray;
use App\Repository\RatingRepositoryInterface;
use Illuminate\Support\Facades\DB;

class RatingsController extends Controller 
{
    protected $Rating;

    public function __construct(RatingRepositoryInterface $rating)
    {
        $this->Rating = $rating;

        $this->middleware('permission:Ratings', ['only' => ['index']]);
        $this->middleware('permission:Edit Rating', ['only' => ['edit', 'update']]);
    }

    public function index()
    {
        // get if order_state = 1
        $ratings = $this->Rating->allRatings()->paginate(10);

        return view('pages.ratings.index', compact('ratings'));
    }

    public function edit($id)
    {
        $ratings = $this->Rating->RatingById($id);
        $workers = InterviewWorker::where('order_id', $ratings->order_id)->get();
        return view('pages.ratings.edit', compact('ratings', 'workers'));
    }

    public function update(StoreRatingsRequest $request, $id)
    {
        $ratings = Rating::findOrFail($id);

        if (!empty($request->worker_id)) {
            DB::beginTransaction();

            try {
                foreach ($request->worker_id as $index => $workerId) {
                    $interviewWorker = InterviewWorker::where('order_id', $ratings->order_id)
                        ->where('worker_id', $workerId)
                        ->first();

                    if (!$interviewWorker) {
                        continue; // تخطي إذا لم يتم العثور على السجل
                    }

                    if ($request->rating_status[$index] == 2) {
                        $acceptance = Acceptance::where('order_id', $ratings->order_id)->first();
                        
                        $acceptanceArray = new AcceptanceArray();
                        $acceptanceArray->acceptance_id = $acceptance->id;
                        $acceptanceArray->order_id = $interviewWorker->order_id;
                        $acceptanceArray->interview_id = $interviewWorker->interview_id;
                        $acceptanceArray->worker_id = $workerId;

                        if ($acceptanceArray->save()) {
                            $interviewWorker->delete();
                        }
                    } elseif ($request->rating_status[$index] == 3) {
                        $rejection = Rejection::where('order_id', $ratings->order_id)->first();

                        $rejectionArray = new RejectionArray();
                        $rejectionArray->rejection_id = $rejection->id;
                        $rejectionArray->order_id = $interviewWorker->order_id;
                        $rejectionArray->interview_id = $interviewWorker->interview_id;
                        $rejectionArray->worker_id = $workerId;

                        if ($rejectionArray->save()) {
                            $interviewWorker->delete();
                        }
                    }
                }

                DB::commit();
                toastr()->success(trans('pages/ratings/message.message_create_success'));
                return redirect()->route('ratings.index');
            } catch (\Exception $e) {
                DB::rollBack();
                return redirect()->back()->withErrors(trans('pages/ratings/message.message_create_failed'));
            }
        }

        return redirect()->back()->withErrors(trans('pages/ratings/message.message_create_failed'));
    }
}
?>
