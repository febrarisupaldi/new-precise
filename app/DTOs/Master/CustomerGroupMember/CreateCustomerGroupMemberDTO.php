<?php

namespace App\DTOs\Master\CustomerGroupMember;

// php namespace
use App\DTOs\BaseDTO;

class CreateCustomerGroupMemberDTO extends BaseDTO
{
    // Define properties here
    // public $property;

    public function __construct(
        public readonly int $customer_id,
        public readonly int $customer_group_id,
        public readonly string $created_by,
    ) {}


    public static function fromArray(array $data): static
    {
        return new static(
            customer_id: (int) $data['customer_id'],
            customer_group_id: (int)$data['customer_group_id'],
            created_by: (string)$data['created_by']
        );
    }
}
