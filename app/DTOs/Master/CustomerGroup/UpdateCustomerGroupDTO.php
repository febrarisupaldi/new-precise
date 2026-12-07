<?php

namespace App\DTOs\Master\CustomerGroup;


use App\DTOs\Traits\AuditDTO;
use App\DTOs\BaseDTO;

class UpdateCustomerGroupDTO extends BaseDTO
{
    // Define properties here
    use AuditDTO;
    public function __construct(
        public readonly string $group_code,
        public readonly string $group_name,
        public readonly string $group_description,
        public readonly int $updated_by,
        public readonly string $reason
    ) {}


    public static function fromArray(array $data): static
    {
        return new static(
            group_code: (string)$data['group_code'],
            group_name: (string)$data['group_name'],
            group_description: (string)$data['group_description'],
            updated_by: (int)$data['updated_by'],
            reason: (string)$data['reason']
        );
    }
}
