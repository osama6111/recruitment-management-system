<?php

namespace App\DTOs\Interview;

class InterviewDTO
{
    public $order_id;
    public $date_day;
    public $time_day;
    public $location;
    public $interview_type;
    public $interview_status_id = 1;


    // Constructor يقبل مصفوفة
    public function __construct(array $data)
    {
        $this->order_id = $data['order_id'] ?? null;
        $this->date_day = $data['date_day'] ?? null;
        $this->time_day = $data['time_day'] ?? null;
        $this->location = $data['location'] ?? null;
        $this->interview_type = $data['interview_type'] ?? null;
        $this->interview_status_id = $data['interview_status_id'] ?? 1;

    }

    // دالة لإنشاء الكائن من مصفوفة
    public static function fromArray(array $data): self
    {
        return new self($data);
    }

    // دالة لتحويل الكائن إلى مصفوفة
    public function toArray(): array
    {
        return [
            'order_id' => $this->order_id,
            'date_day' => $this->date_day,
            'time_day' => $this->time_day,
            'location' => $this->location,
            'interview_type' => $this->interview_type,
            'interview_status_id' => $this->interview_status_id,

        ];
    }
}
