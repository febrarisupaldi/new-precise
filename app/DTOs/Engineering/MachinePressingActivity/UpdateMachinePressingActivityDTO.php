<?php

namespace App\DTOs\Engineering\MachinePressingActivity;


use App\DTOs\Traits\AuditDTO;

use App\DTOs\BaseDTO;
use Illuminate\Http\Request;

class UpdateMachinePressingActivityDTO extends BaseDTO
{
    // Define properties here
    use AuditDTO;

    public function __construct(
        public readonly ?int $machine_pressing_id,
        public readonly ?int $mold_pressing_hd_id,
        public readonly ?string $trans_date,
        public readonly string $activity_date,
        public readonly ?int $shift,
        public readonly ?string $activity_location,
        public readonly ?string $setter_mold_nik,
        public readonly ?string $machine_status_code,
        public readonly ?string $mold_status_code,
        public readonly ?string $description,
        public readonly string $updated_by,
        public readonly string $reason,
    ) {}


    public static function fromArray(array $data): static
    {
        return new static(
            machine_pressing_id: isset($data['machine_pressing_id']) ? (int) $data['machine_pressing_id'] : null,
            mold_pressing_hd_id: isset($data['mold_pressing_hd_id']) ? (int) $data['mold_pressing_hd_id'] : null,
            trans_date: isset($data['trans_date']) ? (string) $data['trans_date'] : null,
            activity_date: (string) $data['activity_date'],
            shift: isset($data['shift']) ? (int) $data['shift'] : null,
            activity_location: isset($data['activity_location']) ? (string) $data['activity_location'] : null,
            setter_mold_nik: (string) $data['setter_mold_nik'],
            machine_status_code: isset($data['machine_status_code']) ? (string) $data['machine_status_code'] : null,
            mold_status_code: isset($data['mold_status_code']) ? (string) $data['mold_status_code'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            updated_by: (string) $data['updated_by'],
            reason: (string) $data['reason'],
        );
    }
}
