<?php

namespace App\DTOs\Master\CustomerGroupMember;


use App\DTOs\Traits\AuditDTO;

use App\DTOs\BaseDTO;

class UpdateCustomerGroupMemberDTO extends BaseDTO
{
    // Define properties here
    use AuditDTO;



    public function __construct(
        public readonly int $customer_id,
        public readonly int $customer_group_id,
        public readonly string $updated_by,
        public readonly string $reason
    ) {}


    public static function fromArray(array $data): static
    {
        return new static(
            customer_id: (int)$data['customer_id'],
            customer_group_id: (int)$data['customer_group_id'],
            updated_by: (string) $data['updated_by'],
            reason: (string) $data['reason']
        );
    }
}
