<?php

namespace App\DTOs\Master\CustomerGroup;

// php namespace
use App\DTOs\BaseDTO;

class CreateCustomerGroupDTO extends BaseDTO
{
    // Define properties here
    // public $property;

    public function __construct(
        public readonly string $group_code,
        public readonly string $group_name,
        public readonly ?string $group_description,
        public readonly int $created_by
    ) {}


    public static function fromArray(array $data): static
    {
        return new static(
            group_code: (string)$data['group_code'],
            group_name: (string)$data['group_name'],
            group_description: (string)$data['group_description'] ?? null,
            created_by: (string)$data['created_by']
        );
    }
}
