<?php

namespace App\DTOs\Client;
class ClientDTO
{
    // CR_upoad
    public function __construct(
        public string $name,
        public string $phone,
        public string $VAT_number,
        public string $company,
        public string $field,
        public ?string $CR_upoad = null

    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['client_name'],
            phone: $data['phone_number'],
            VAT_number: $data['VAT_number'],
            company: $data['company'],
            field: $data['field'],
            CR_upoad: $data['CR_upoad'] ?? null // ✅ تمرير الملف

        );
    }

    public function toArray(): array
    {
        return [
            'client_name' => $this->name,
            'phone_number' => $this->phone,
            'VAT_number' => $this->VAT_number,
            'company' => $this->company,
            'field' => $this->field,
            'CR_upoad' => $this->CR_upoad // ✅ إضافة الملف للمصفوفة

        ];
    }
}

