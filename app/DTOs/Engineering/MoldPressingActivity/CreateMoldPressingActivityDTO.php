<?php

namespace App\DTOs\Engineering\MoldPressingActivity;

// php namespace
use App\DTOs\BaseDTO;
use Illuminate\Http\Request;

class CreateMoldPressingActivityDTO extends BaseDTO
{
    public function __construct(
        public readonly ?int $mold_pressing_hd_id,
        public readonly string $activity_date,
        public readonly string $activity_type,
        public readonly string $location,
        public readonly ?int $mold_repair_request_ml_hd_id,
        public readonly ?string $description,
        public readonly ?int $mold_do_hd_id,
        public readonly string $created_by
    ) {}


    public static function fromArray(array $data): static
    {
        return new static(
            mold_pressing_hd_id: isset($data['mold_pressing_hd_id']) ? (int) $data['mold_pressing_hd_id'] : null,
            activity_date: (string) $data['activity_date'] ?? $data['trans_date'],
            activity_type: (string) $data['mold_status_code'],
            location: (string) $data['location'],
            mold_repair_request_ml_hd_id: isset($data['mold_repair_request_ml_hd_id']) ? (int) $data['mold_repair_request_ml_hd_id'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            mold_do_hd_id: isset($data['mold_do_hd_id']) ? (int) $data['mold_do_hd_id'] : null,
            created_by: (string) $data['created_by']
        );
    }
}
