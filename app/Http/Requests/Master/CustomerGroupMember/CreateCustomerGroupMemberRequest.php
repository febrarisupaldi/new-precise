<?php

namespace App\Http\Requests\Master\CustomerGroupMember;

use App\Http\Requests\BaseApiRequest;

class CreateCustomerGroupMemberRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'integer', 'exists:customer,customer_id'],
            'customer_group_id' => ['required', 'integer', 'exists:' . app('customer_group')->getTableName() . ',' . app('customer_group')->getPrimaryKey()],
            'created_by' => ['required', 'string', 'max:100']
        ];
    }
}
