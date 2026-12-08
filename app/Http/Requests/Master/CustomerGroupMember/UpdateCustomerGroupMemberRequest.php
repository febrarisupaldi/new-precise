<?php

namespace App\Http\Requests\Master\CustomerGroupMember;

use App\Http\Requests\BaseApiRequest;

class UpdateCustomerGroupMemberRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'updated_by' => ['required', 'string', 'max:100'],
            'reason'     => ['required', 'string'],
        ];
    }
}
