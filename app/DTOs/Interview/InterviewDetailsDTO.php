<?php

namespace App\DTOs\Interview;

class InterviewDetailsDTO
{
    public $interview_id;
    public $worker_id;
    public $order_id;
    public $notes;

    // Constructor يقبل مصفوفة
    public function __construct(array $data)
    {
        $this->interview_id = $data['interview_id'] ?? null;
        $this->worker_id = $data['worker_id'] ?? null;
        $this->order_id = $data['order_id'] ?? null;
        $this->notes = $data['notes'] ?? null;
    }

    // لتحويل المصفوفة إلى كائن InterviewDetailsDTO
    public static function fromArray(array $data): self
    {
        return new self($data); // تم تمرير المصفوفة مباشرة إلى الـ Constructor
    }

    // لتحويل الكائن إلى مصفوفة
    public function toArray(): array
    {
        return [
            'interview_id' => $this->interview_id,
            'worker_id' => $this->worker_id,
            'order_id' => $this->order_id,
            'notes' => $this->notes,

        ];
    }
}
