<?php

namespace App\Repository\Interfaces;
interface BaseRepositoryInterface
{
    public function getAll();
    public function InterviewIds();
    public function findById($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
}
