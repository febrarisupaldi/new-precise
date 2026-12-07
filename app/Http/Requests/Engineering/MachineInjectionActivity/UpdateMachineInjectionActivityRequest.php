<?php

namespace App\Http\Requests\Engineering\MachineInjectionActivity;

use App\Http\Requests\BaseApiRequest;

class UpdateMachineInjectionActivityRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'machine_injection_id'  => ['required', 'exists:machine_injection,machine_injection_id'],
            'mold_injection_hd_id'  => ['nullable', 'exists:mold_injection_hd,mold_injection_hd_id'],
            'activity_date'         => ['nullable', 'date_format:Y-m-d'],
            'setter_mold_nik'       => ['nullable', 'exists:users,user_id'],
            'description'           => ['nullable', 'max:250'],
            'updated_by'            => ['required', 'string', 'max:100'],
            'reason'                => ['required', 'string', 'max:250'],
        ];
    }
}
