<?php 

namespace App\Repository\Worker;

use App\Models\WorkerDetail;
use App\Repository\Interfaces\BaseRepository;

class WorkerDetailsRepository extends BaseRepository implements WorkerDetailsRepositoryInterface
{
    protected $model;

    public function __construct(WorkerDetail $workerDetails)
    {
        $this->model = $workerDetails;
    }

    public function getWorkerDetailsById($workerId)
    {

    }


    // 🟢 إنشاء تفاصيل جديدة للعامل
    public function create(array $data)
    {
        return $this->model->create($data);
    }

    // 🔍 البحث عن تفاصيل عامل بواسطة `worker_id`

    public function findByWorkerId($workerId)
    {
        return $this->model->where('worker_id', $workerId)->first();
    }


    // 📝 تحديث بيانات تفاصيل العامل
    public function updateByWorkerId(int $workerId, array $data)
    {
        $workerDetails = $this->findByWorkerId($workerId);
        return $workerDetails ? tap($workerDetails)->update($data) : null;
    }

    // ❌ حذف تفاصيل عامل
    public function deleteByWorkerId(int $workerId)
    {
        return $this->model->where('worker_id', $workerId)->delete();
    }
}