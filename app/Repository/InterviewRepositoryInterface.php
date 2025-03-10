<?php 

namespace App\Repository;

interface InterviewRepositoryInterface

{

    public function getInterviews();
    public function getInterviewByPk($pk);
    public function getAvilableWorkersIds();
    public function getNotAvilableWorkersIds();
    public function getAllWorkerIdsInIThisOrder($order_id);
    public function getAllWorkerIdsInIThisInterview($interview_id);
    public function getOrderDetails($order_id);
    public function getAllEmployeementIdsFromIntervireWorker($interview_id);

    public function getAllEvaluateIdsFromInterviewWorker($interview_id);


    // public function HandelData($data);




}