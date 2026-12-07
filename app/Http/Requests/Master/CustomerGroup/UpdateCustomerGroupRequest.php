<?php

namespace App\Http\Requests\Master\CustomerGroup;

use App\Http\Requests\BaseApiRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerGroupRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'group_code' => ['required', 'string', 'max:15', Rule::unique('customer_group')->ignore($this->group_code, 'group_code')],
            'group_name' => ['required', 'string', 'max:50', Rule::unique('customer_group')->ignore($this->group_name, 'group_name')],
            'group_description' => ['nullable', 'string', 'max:255'],
            'updated_by' => ['required', 'string', 'max:100'],
            'reason'     => ['required', 'string'],
        ];
    }
}
