<?php

namespace App\DTOs\Engineering\MachineInjectionActivity;


use App\DTOs\Traits\AuditDTO;
use App\DTOs\BaseDTO;

class UpdateMachineInjectionActivityDTO extends BaseDTO
{
    // Define properties here
    use AuditDTO;

    public function __construct(
        public readonly int $machine_injection_id,
        public readonly ?int $mold_injection_hd_id,
        public readonly ?string $activity_date,
        public readonly string $setter_mold_nik,
        public readonly ?string $description,
        public readonly string $updated_by,
        public readonly string $reason,
    ) {}


    public static function fromArray(array $data): static
    {
        return new static(
            machine_injection_id: (int) $data['machine_injection_id'],
            mold_injection_hd_id: isset($data['mold_injection_hd_id']) ? (int) $data['mold_injection_hd_id'] : null,
            activity_date: isset($data['activity_date']) ? (string) $data['activity_date'] : null,
            setter_mold_nik: (string) $data['setter_mold_nik'],
            description: isset($data['description']) ? (string) $data['description'] : null,
            updated_by: (string) $data['updated_by'],
            reason: (string) $data['reason'],
        );
    }
}
