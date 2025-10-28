<?php

namespace App\Repository\Interview;

use App\Models\InterviewWorker;

class InterviewDetailsRepository implements InterviewDetailsRepositoryInterface
{
    protected $model;

    public function __construct(InterviewWorker $interviewWorker)
    {
        $this->model = $interviewWorker;
    }

    // إنشاء سجل جديد لتفاصيل المقابلة
    public function create(array $data)
    {
        return $this->model->create($data);
    }

    // العثور على تفاصيل المقابلة باستخدام ID المقابلة
    public function findByInterviewId(int $interviewId)
    {
        return $this->model->where('interview_id', $interviewId)->first();
    }

    public function findAllByInterviewIds(int $interviewId)
    {
        return $this->model->where('interview_id', $interviewId)->get();
    }

    // تحديث تفاصيل المقابلة
    public function update(int $interviewDetailsId, array $data)
    {
        $interviewDetails = $this->model->find($interviewDetailsId);
        if (!$interviewDetails) {
            return null;  // لا يوجد سجل للمقابلة
        }

        $interviewDetails->update($data);
        return $interviewDetails;
    }

    // حذف تفاصيل المقابلة
    public function delete(int $interviewDetailsId)
    {
        $interviewDetails = $this->model->find($interviewDetailsId);
        if (!$interviewDetails) {
            return false;
        }

        return $interviewDetails->delete();
    }

    // جلب جميع تفاصيل المقابلات
    public function getAll()
    {
        return $this->model->all();
    }
}
