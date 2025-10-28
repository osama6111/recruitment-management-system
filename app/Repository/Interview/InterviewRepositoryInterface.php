<?php 

namespace App\Repository\Interview;

interface InterviewRepositoryInterface

{

    public function getAll();
    public function getAllBystatus($status_id);
    public function interviewIds();
    public function findById($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function updateStatus(int $interviewId, string $status);


}