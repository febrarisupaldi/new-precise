<?php

namespace App\DTOs\Engineering\TechnicianActivity;


use App\DTOs\Traits\AuditDTO;
use App\DTOs\BaseDTO;

class UpdateTechnicianActivityDTO extends BaseDTO
{
    use AuditDTO;
    public string $updated_by;
    public string $reason;


    public function __construct() {}


    public static function fromArray(array $data): static
    {
        return new static();
    }
}
