<?php 

namespace App\DTOs\Worker;

use Illuminate\Support\Facades\Auth;

class WorkerDetailsDTO
{

    public ?string $worker_id;
    public ?string $dop;
    public ?int $gender_id;
    public ?string $phone_number;
    public ?string $nationality;
    public ?int $postion_id;
    public ?int $number_of_transfer;
    public ?string $location;
    public ?string $current_salary;
    public ?string $asking_sallary;
    public ?string $accommodation;
    public ?string $IBAN;
    public ?string $email;
    public ?int $ads_gate_id;
    public ?string $outsource_reference;
    public ?string $cv_file;
    public ?string $profile_image;
    public ?int $user_id;


    public function __construct(array $data)
    {
        $this->worker_id = $data['worker_id'] ?? null;
        $this->dop = $data['dop'] ?? null;
        $this->gender_id = $data['gender_id'] ?? null;
        $this->phone_number = $data['phone_number'] ?? null;
        $this->nationality = $data['nationality'] ?? null;
        $this->postion_id = $data['postion_id'] ?? null;
        $this->number_of_transfer = $data['number_of_transfer'] ?? null;
        $this->location = $data['location'] ?? null;
        $this->current_salary = $data['current_salary'] ?? null;
        $this->asking_sallary = $data['asking_sallary'] ?? null;
        $this->accommodation = $data['accommodation'] ?? null;
        $this->IBAN = $data['IBAN'] ?? null;
        $this->email = $data['email'] ?? null;
        $this->ads_gate_id = $data['ads_gate_id'] ?? null;
        $this->outsource_reference = $data['outsource_reference'] ?? null;
        $this->cv_file = $data['cv_file'] ?? null;
        $this->profile_image = $data['profile_image'] ?? null;
        $this->user_id = $data['user_id'] ?? Auth::id();
     

    }

    public static function fromArray(array $data): self
    {
        return new self($data);
    }

    public function toArray(): array
    {
        return [
            'worker_id' => $this->worker_id,
            'dop' => $this->dop,
            'gender_id' => $this->gender_id,
            'phone_number' => $this->phone_number,
            'nationality' => $this->nationality,
            'postion_id' => $this->postion_id,
            'number_of_transfer' => $this->number_of_transfer,
            'location' => $this->location,
            'current_salary' => $this->current_salary,
            'asking_sallary' => $this->asking_sallary,
            'accommodation' => $this->accommodation,
            'IBAN' => $this->IBAN,
            'email' => $this->email,
            'ads_gate_id' => $this->ads_gate_id,
            'outsource_reference' => $this->outsource_reference,
            'profile_image' => $this->profile_image,
            'cv_file' => $this->cv_file,
            'user_id' => $this->user_id,
        ];
    }
}