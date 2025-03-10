<?php 

namespace App\Repository;

use App\Models\Acceptance;
use App\Models\Interview;
use App\Models\InterviewWorker;
use App\Models\OrderDetail;
use App\Models\Rating;
use App\Models\Worker;

class RatingRepository implements RatingRepositoryInterface
{

    public $success = [];
    public $reject = [];
    public $stay = [];


    public function allRatings()
    {
        return Rating::paginate(10);
    }

    public function RatingById($rating_id)
    {
        return Rating::findOrFail($rating_id);
    }


    /**
     * حفظ تقييمات العمال في الجداول المناسبة
     */
    public function StoreWorkerRatings(array $workerIds, array $ratingStatuses)
    {

        foreach ($workerIds as $index => $workerId)
        {
            $ratingStatus = $ratingStatuses[$index];

            // الحصول على الموديل المناسب وإدخال البيانات
            $this->storeRating($workerId, $ratingStatus);
        }
    }

    private function getModelByRatingStatus(string $ratingStatus)
    {
        return match ($ratingStatus) {
            '1' => new InterviewWorker(),
            '2' => new Acceptance(),
            default => null,
        };
    }
    


    private function storeRating($workerId, $ratingStatus)
    {
        $model = $this->getModelByRatingStatus($ratingStatus);
    
        if (!$model) {
            return; // لا تفعل شيئًا إذا لم يكن هناك نموذج متاح
        }

        dd($model);
    
        // إدخال البيانات في الجدول الرئيسي
        $record = $model->create([
            'status' => $ratingStatus,
            'created_at' => now(),
        ]);
    
        // إدخال العامل في الجدول الفرعي المناسب
        $this->addWorkerToSubTable($record, $workerId, $ratingStatus);
    }



private function addWorkerToSubTable($record, $workerId, $ratingStatus)
{
    match ($ratingStatus) {
        '1' => $record->interviewWorkers()->create(['worker_id' => $workerId]),
        '2' => $record->acceptedWorkers()->create(['worker_id' => $workerId]),
        '3' => $record->rejectedWorkers()->create(['worker_id' => $workerId, 'reason' => 'Not qualified']),
        default => null,
    };
}






  

}