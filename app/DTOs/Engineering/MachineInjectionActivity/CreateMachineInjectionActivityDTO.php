<?php

namespace App\DTOs\Engineering\MachineInjectionActivity;

// php namespace
use App\DTOs\BaseDTO;
use Illuminate\Http\Request;

class CreateMachineInjectionActivityDTO extends BaseDTO
{
    // Define properties here
    // public $property;

    public function __construct(
        public readonly int $machine_injection_id,
        public readonly ?int $mold_injection_hd_id,
        public readonly ?string $activity_date,
        public readonly ?string $setter_mold_nik,
        public readonly ?string $description,
        public readonly string $created_by
    ) {}


    public static function fromArray(array $data): static
    {
        return new static(
            machine_injection_id: (int) $data['machine_injection_id'],
            mold_injection_hd_id: isset($data['mold_injection_hd_id']) ? (int) $data['mold_injection_hd_id'] : null,
            activity_date: isset($data['activity_date']) ? (string) $data['activity_date'] : null,
            setter_mold_nik: isset($data['setter_mold_nik']) ? (string) $data['setter_mold_nik'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            created_by: (string) $data['created_by']
        );
    }
}
