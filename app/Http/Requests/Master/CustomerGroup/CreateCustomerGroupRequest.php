<?php

namespace App\Http\Requests\Master\CustomerGroup;

use App\Http\Requests\BaseApiRequest;

class CreateCustomerGroupRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'group_code' => ['required', 'string', 'max:15', 'unique:customer_group,group_code'],
            'group_name' => ['required', 'string', 'max:50', 'unique:customer_group,group_name'],
            'group_description' => ['nullable', 'string', 'max:255'],
            'created_by' => ['required', 'string', 'max:100']
        ];
    }
}
