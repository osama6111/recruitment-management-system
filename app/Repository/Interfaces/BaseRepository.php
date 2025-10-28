<?php

namespace App\Repository\Interfaces;

use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository implements BaseRepositoryInterface
{
    protected $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    public function getAll()
    {
        return $this->model->all();
    }

    public function interviewIds()
    {
        return $this->model::pluck('id')->toArray();
    }
    

    public function findById($id)
    {
        return $this->model::find($id);
    }
    
    public function updateStatus(int $interviewId, string $status)
    {
        $interview = $this->model->findOrFail($interviewId);

        $interview->status = $status;
    
        return $interview->save();
    }


    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $record = $this->findById($id);
        $record->update($data);
        return $record;
    }

    public function delete($id)
    {
        $record = $this->findById($id);
        return $record->delete();
    }
}
