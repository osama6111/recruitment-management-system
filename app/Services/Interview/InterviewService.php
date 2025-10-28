<?php

namespace App\Services\Interview;

use App\DTOs\Interview\InterviewDTO;
use App\DTOs\Interview\InterviewDetailsDTO;
use App\Repository\Interview\InterviewDetailsRepositoryInterface;
use App\Repository\Interview\InterviewRepositoryInterface;
use Illuminate\Support\Collection;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class InterviewService
{
    protected $interviewRepository;
    protected $interviewDetailsRepository;

    public function __construct(InterviewRepositoryInterface $interviewRepository, InterviewDetailsRepositoryInterface $interviewDetailsRepository)
    {
        $this->interviewRepository = $interviewRepository;
        $this->interviewDetailsRepository = $interviewDetailsRepository;
    }

    // إنشاء مقابلة جديدة
    public function createInterview(InterviewDTO $interviewDTO, InterviewDetailsDTO $interviewDetailsDTO)
    {
        DB::beginTransaction();

        try {
            // إنشاء المقابلة
            $interview = $this->interviewRepository->create($interviewDTO->toArray());
    
            if ($interview) {
                // إذا كانت worker_id مصفوفة أو مجرد قيمة واحدة
                $workerIds = is_array($interviewDetailsDTO->worker_id) ? $interviewDetailsDTO->worker_id : [$interviewDetailsDTO->worker_id];
    
                foreach ($workerIds as $workerId) {
                    $detailsData = [
                        'interview_id' => $interview->id,
                        'worker_id' => $workerId,
                        'order_id' => $interview->order_id,  // تأكد من أن order_id يأتي من المقابلة
                        'notes' => '..'
                    ];    
                    // حفظ تفاصيل المقابلة
                    $this->interviewDetailsRepository->create($detailsData);
                }

                DB::commit();
                return $interview;
            }
    
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            throw new Exception(trans('pages/interviews/message.message_create_failed'));
        }
    }

    // تحديث مقابلة
    public function updateInterview($id, InterviewDTO $interviewDTO, InterviewDetailsDTO $interviewDetailsDTO)
    {
        DB::beginTransaction();

        try {
            // تحديث المقابلة باستخدام معطيات الـ DTO
            $interview = $this->interviewRepository->update($id, $interviewDTO->toArray());

            if ($interview) {
                // استرجاع آخر تفاصيل المقابلة المرتبطة بالمقابلة
                $lastDetails = $this->interviewDetailsRepository->findAllByInterviewIds($interview->id);

                // إذا كانت هناك تفاصيل سابقة، نقوم بحذفها
                if ($lastDetails && $lastDetails->count() > 0) {
                    foreach ($lastDetails as $detail) {
                        $detail->delete();  // حذف التفاصيل القديمة
                    }
                }

                // التأكد من أن worker_id هو مصفوفة، إذا لم يكن كذلك، نحوله إلى مصفوفة
                $workerIds = is_array($interviewDetailsDTO->worker_id) ? $interviewDetailsDTO->worker_id : [$interviewDetailsDTO->worker_id];

                // إضافة تفاصيل المقابلة الجديدة
                foreach ($workerIds as $workerId) {
                    $detailsData = [
                        'interview_id' => $interview->id,
                        'worker_id' => $workerId,
                        'order_id' => $interview->order_id,  // التأكد من أن order_id يأتي من المقابلة
                        'notes' => '..' // يمكن تعديل الملاحظات حسب الحاجة
                    ];

                    // حفظ تفاصيل المقابلة الجديدة
                    $this->interviewDetailsRepository->create($detailsData);
                }

                DB::commit();
                return $interview;
            }

        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            throw new Exception(trans('pages/interviews/message.message_create_failed'));
        }
    }

    // تحديث حالة المقابلة
    public function updateInterviewStatus(int $interviewId, string $status): bool
    {
        try {
            // التحقق من وجود المقابلة
            $interview = $this->interviewRepository->findById($interviewId);
            if (!$interview) {
                throw new Exception("المقابلة غير موجودة");
            }

            // تحديث الحالة
            $this->interviewRepository->updateStatus($interviewId, $status);

            return true;
        } catch (Exception $e) {
            throw new Exception("حدث خطأ أثناء تحديث حالة المقابلة: " . $e->getMessage());
        }
    }

    // إضافة تفاصيل المقابلة
    public function addInterviewDetails(array $data): InterviewDetailsDTO
    {
        try {
            // تحويل المصفوفة إلى كائن InterviewDetailsDTO
            $interviewDetailsDTO = InterviewDetailsDTO::fromArray($data);

            // حفظ تفاصيل المقابلة عبر الواجهة
            $this->interviewDetailsRepository->create($interviewDetailsDTO->toArray());

            return $interviewDetailsDTO;
        } catch (Exception $e) {
            throw new Exception("حدث خطأ أثناء إضافة تفاصيل المقابلة: " . $e->getMessage());
        }
    }

    // الحصول على تفاصيل مقابلة معينة
    public function getInterviewDetails(int $interviewId): ?InterviewDetailsDTO
    {
        try {
            $interviewDetails = $this->interviewDetailsRepository->findByInterviewId($interviewId);
            if (!$interviewDetails) {
                throw new Exception("تفاصيل المقابلة غير موجودة");
            }

            return InterviewDetailsDTO::fromArray($interviewDetails->toArray());
        } catch (Exception $e) {
            throw new Exception("حدث خطأ أثناء جلب تفاصيل المقابلة: " . $e->getMessage());
        }
    }

    // الحصول على جميع المقابلات
    public function getAllInterviews(): Collection
    {
        try {
            return $this->interviewRepository->getAll();
        } catch (Exception $e) {
            throw new Exception("حدث خطأ أثناء جلب جميع المقابلات: " . $e->getMessage());
        }
    }

    public function getAllInterviewsByStatus($status_id)
    {
        try {
            return $this->interviewRepository->getAllBystatus($status_id);
        } catch (Exception $e) {
            throw new Exception("حدث خطأ أثناء جلب جميع المقابلات: " . $e->getMessage());
        }
    }
    

    public function getInterviewsPk($id)
    {
        try {
            return $this->interviewRepository->findById($id);
        } catch (Exception $e) {
            throw new Exception("حدث خطأ أثناء جلب المقابلة: " . $e->getMessage());
        }
    }

    // الحصول على جميع معرفات المقابلات
    public function getInterviewIds(): array
    {
        try {
            return $this->interviewRepository->interviewIds();
        } catch (Exception $e) {
            throw new Exception("حدث خطأ أثناء جلب معرفات المقابلات: " . $e->getMessage());
        }
    }

    // حذف المقابلة
    public function destroyInterview(int $interviewId)
    {
        DB::beginTransaction();

        try {
            // العثور على المقابلة
            $interview = $this->interviewRepository->findById($interviewId);
    
            if ($interview) {
                // استرجاع تفاصيل المقابلة
                $interviewDetails = $interview->worker_lists;
    
                // تحديث حالة العمال إلى "متاح" (worker_status = 1)
                foreach ($interviewDetails as $detail) {
                    $worker = $detail->worker;
                    $worker->update(['worker_status' => 1]); 
                }
    
                // حذف جميع تفاصيل المقابلة المرتبطة
                $interview->worker_lists()->delete();
                $interview->ratingArrays()->delete();
                $interview->acceptanceArrays()->delete();
                $interview->rejectionArray()->delete();
                $interview->contract()->delete();
    
                // الآن حذف المقابلة نفسها
                $interview->delete();
    
                DB::commit();
                return true;
            } else {
                throw new Exception('المقابلة غير موجودة');
            }
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            throw new Exception('حدث خطأ أثناء حذف المقابلة: ' . $e->getMessage());
        }
    }
}
