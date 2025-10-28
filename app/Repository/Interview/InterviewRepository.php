<?php 

namespace App\Repository\Interview;

use App\Models\Interview;

use App\Repository\Interfaces\BaseRepository;

class InterviewRepository extends BaseRepository implements InterviewRepositoryInterface
{

    public function __construct(Interview $interview)
    {
        parent::__construct($interview);
    }

    public function getAllByStatus($status_id)
    {
        return $this->model::whereHas('order', function ($query) use ($status_id) {
        $query->where('order_status_id', $status_id);
        }) ->with([
            'order:id,serial_number,client_nationality,client_id',
            'order.client:id,client_name,company'
        ])->paginate(10);


    }





}