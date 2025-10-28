<?php 

namespace App\Repository\Worker;

interface WorkerDetailsRepositoryInterface 
{
    public function findByWorkerId($workerId);
    public function updateByWorkerId(int $workerId, array $data);
    public function getWorkerDetailsById($workerId);
    public function getAll();
    public function findById($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
}
