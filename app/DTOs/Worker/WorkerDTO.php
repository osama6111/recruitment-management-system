<?php

namespace App\DTOs\Worker;


class WorkerDTO

{
    public function __construct(
    public string $worker_name,
    public string $residence_num,
    public string $residence_date,
    public string $residence_status_id,
    public string $worker_status,

    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            worker_name: $data['worker_name'],
            residence_num: $data['residence_num'],
            residence_date: $data['residence_date'],
            residence_status_id: $data['residence_status_id'],
            worker_status: 1,

        );
    }

    public function toArray(): array
    {
        return [
            'worker_name' => $this->worker_name,
            'residence_num' => $this->residence_num,
            'residence_date' => $this->residence_date,
            'residence_status_id' => $this->residence_status_id,
            'worker_status' => $this->worker_status,

        ];
    }
}