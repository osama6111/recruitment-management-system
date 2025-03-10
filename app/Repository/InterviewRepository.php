<?php 

namespace App\Repository;

use App\Models\Interview;
use App\Models\InterviewWorker;
use App\Models\OrderDetail;
use App\Models\Worker;

class InterviewRepository implements InterviewRepositoryInterface
{

    public function getInterviews()
    {
        return Interview::paginate(10);
    }

    public function getInterviewByPk($pk)
    {
        return Interview::findOrFail($pk);
    }
    public function getAvilableWorkersIds()
    {
        return Worker::where('worker_status', '!=', '3')->get();
    }

    public function getNotAvilableWorkersIds()
    {
        return Worker::where('worker_status', '=', '3')->pluck('id')->toArray();
    }

    public function getAllWorkerIdsInIThisOrder($order_id)
    {
        return InterviewWorker::where('order_id', '=', $order_id)->pluck('worker_id')->toArray();
    }

    public function getAllWorkerIdsInIThisInterview($interview_id)
    {
        return InterviewWorker::where('interview_id', '=', $interview_id)->pluck('worker_id')->toArray();
    }


    public function getOrderDetails($order_id)
    {
       return OrderDetail::where('order_id', '=', $order_id)->get();
    }

    public function getAllEmployeementIdsFromIntervireWorker($interview_id)
    {
        return InterviewWorker::where('interview_id', '=', $interview_id)->where('emplpyement_status', '=', 1)->pluck('worker_id')->toArray();

    }

    public function getAllEvaluateIdsFromInterviewWorker($interview_id)
    {
        return InterviewWorker::where('interview_id', '=', $interview_id)->where('accepts_status', '=', 1)->pluck('worker_id')->toArray();

    }



}