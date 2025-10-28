<?php 

namespace App\Repository\Worker;

use App\Models\Worker;
use App\Repository\Interfaces\BaseRepository;


  
class WorkerRepository extends BaseRepository implements WorkerRepositoryInterface
{

    public function __construct(Worker $worker)
    {
        parent::__construct($worker);
    }

    public function getAll()
    {

        return $this->model->with([
                'worker_detail:id,worker_id,accommodation,postion_id', 
                'worker_detail.potition:id,postion_name', 
                'residence_status:id,residence_status_name'
            ]
        );
    }
}
