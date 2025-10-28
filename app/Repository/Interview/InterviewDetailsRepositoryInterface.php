<?php 

namespace App\Repository\Interview;

interface InterviewDetailsRepositoryInterface
{
    public function create(array $data);
    public function findByInterviewId(int $interviewId);
    public function findAllByInterviewIds(int $interviewId);
    public function update(int $interviewDetailsId, array $data);
    public function delete(int $interviewDetailsId);
    public function getAll();

}