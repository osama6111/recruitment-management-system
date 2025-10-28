<?php

namespace App\Services\Worker;

use App\DTOs\Worker\WorkerDetailsDTO;
use App\DTOs\Worker\WorkerDTO;
use App\Repository\Worker\WorkerDetailsRepositoryInterface;
use App\Repository\Worker\WorkerRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Exception;
use Illuminate\Support\Facades\Storage;

class WorkerService
{
    protected $workerRepository;
    protected $workerDetailsRepository;

    public function __construct(WorkerRepositoryInterface $workerRepository, WorkerDetailsRepositoryInterface $workerDetailsRepository)
    {
        $this->workerRepository = $workerRepository;
        $this->workerDetailsRepository = $workerDetailsRepository;
    }

    public function getAllWorkers()
    {
        return $this->workerRepository->getAll();
    }

    public function getWorkerById($id)
    {
        $worker = $this->workerRepository->findById($id);

        try {
            if ($worker) {
                return $worker;
            }
        } catch (Exception $e) {
            Log::error($e->getMessage());
            throw new Exception(trans('pages/worker/message.message_findById'));
        }
    }

    public function createWorker(WorkerDTO $workertDTO, WorkerDetailsDTO $detailsDTO)
    {
        
        try {
            $worker = $this->workerRepository->create($workertDTO->toArray());
            if ($worker) {
                $detailsData = array_merge($detailsDTO->toArray(), ['worker_id' => $worker->id]);
                $this->workerDetailsRepository->create($detailsData);
            }

            return $worker;
        } catch (Exception $e) {
            Log::error($e->getMessage());
            throw new Exception(trans('pages/worker/message.message_create_failed'));
        }
    }

    public function updateWorker($id, WorkerDTO $workerDTO, WorkerDetailsDTO $detailsDTO)
    {
        try {
            // استرجاع العامل باستخدام الـ ID
            $worker = $this->workerRepository->findById($id);
            if (!$worker) {
                throw new Exception(trans('pages/worker/message.message_findById'));
            }
    
            // تحديث بيانات العامل
            $updatedWorker = $this->workerRepository->update($id, $workerDTO->toArray());
    
            // تحديث بيانات التفاصيل المرتبطة بالعامل إذا كانت موجودة
            $detailsData = array_merge($detailsDTO->toArray(), ['worker_id' => $worker->id]);
            $this->workerDetailsRepository->updateByWorkerId($worker->id, $detailsData);
    
            return $updatedWorker;
        } catch (Exception $e) {
            Log::error($e->getMessage());
            throw new Exception(trans('pages/worker/message.message_edit_failed'));
        }
    }

    public function deleteWorkerById($id)
    {
        try {
            // التحقق من وجود العامل
            $worker = $this->workerRepository->findById($id);
            if (!$worker) {
                throw new Exception(trans('pages/worker/labels.message_findById'));
            }
    
            // حذف تفاصيل العامل المرتبطة به
            $this->deleteWorkerDetails($worker->id);
    
            // حذف العامل نفسه
            $this->workerRepository->delete($id);
    
            // حذف ملفات السيرة الذاتية والصورة الشخصية إذا كانت موجودة
            $this->deleteWorkerFiles($worker);
        } catch (Exception $e) {
            Log::error($e->getMessage());
            throw new Exception(trans('pages/workers/message.message_delete_failed'));
        }
    }

    public function deleteWorkerDetails($workerId)
    {
        try {
            // حذف تفاصيل العامل
            $workerDetails = $this->workerDetailsRepository->findByWorkerId($workerId);
            if ($workerDetails) {
                $this->workerDetailsRepository->delete($workerDetails->id);
            }
        } catch (Exception $e) {
            Log::error($e->getMessage());
            throw new Exception(trans('pages/workes/message.message_delete_details_failed'));
        }
    }

    public function deleteWorkerFiles($worker)
    {
        try {
            // التحقق من وجود ملفات السيرة الذاتية والصورة الشخصية
            if ($worker->worker_details) {
                if (Storage::disk('public')->exists($worker->worker_details->cv_file)) {
                    Storage::disk('public')->delete($worker->worker_details->cv_file);
                }

                if (Storage::disk('public')->exists($worker->worker_details->profile_image)) {
                    Storage::disk('public')->delete($worker->worker_details->profile_image);
                }
            }
        } catch (Exception $e) {
            Log::error($e->getMessage());
            throw new Exception(trans('pages/worker/message.message_delete_files_failed'));
        }
    }
}
