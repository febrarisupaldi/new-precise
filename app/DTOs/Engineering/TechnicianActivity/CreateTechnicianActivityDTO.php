<?php

namespace App\DTOs\Engineering\TechnicianActivity;

// php namespace
use App\DTOs\BaseDTO;

class CreateTechnicianActivityDTO extends BaseDTO
{
    // Define properties here
    // public $property;

    public function __construct(
        public readonly string $technician_id,
        public readonly string $activity_type,
        public readonly ?int $repair_request_id,
        public readonly string $activity_date,
        public readonly int $activity_shift,
        public readonly string $start_date,
        public readonly string $end_date,
        public readonly int $machine_pressing_id,
        public readonly ?string $description,
        public readonly ?string $action,
        public readonly ?string $part_name,
        public readonly ?int $part_qty,
        public readonly ?string $activity_status_code,
        public readonly ?string $activity_result,
        public readonly string $created_by
    ) {}


    public static function fromArray(array $data): static
    {
        return new static(
            technician_id: (int) $data['technician_id'],
            activity_type: (string) $data['activity_type'],
            repair_request_id: isset($data['repair_request_id']) ? (int) $data['repair_request_id'] : null,
            activity_date: (string) $data['activity_date'],
            activity_shift: (int) $data['activity_shift'],
            start_date: (string) $data['start_date'],
            end_date: (string) $data['end_date'],
            machine_pressing_id: (int) $data['machine_pressing_id'],
            description: isset($data['description']) ? (string) $data['description'] : null,
            action: isset($data['action']) ? (string) $data['action'] : null,
            part_name: isset($data['part_name']) ? (string) $data['part_name'] : null,
            part_qty: isset($data['part_qty']) ? (int) $data['part_qty'] : null,
            activity_status_code: isset($data['activity_status_code']) ? (string) $data['activity_status_code'] : null,
            activity_result: isset($data['activity_result']) ? (string) $data['activity_result'] : null,
            created_by: (string) $data['created_by'],
        );
    }
}
