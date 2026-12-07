<?php

namespace App\Http\Requests\Engineering\TechnicianActivity;

use App\Http\Requests\BaseApiRequest;

class UpdateTechnicianActivityRequest extends BaseApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "technician_id"         => ["required", "exists:mysql2.dbhrd.newdatakar,NIP"],
            "activity_type"         => ["required", "string", "in:Preventive,Repair"],
            "repair_request_id"     => ["nullable", "exists:machine_pressing_repair_request,request_id"],
            "activity_date"         => ["required", "date_format:Y-m-d"],
            "activity_shift"        => ["required", "in:1,2,3"],
            "start_date"            => ["required", "date_format:Y-m-d H:i:s"],
            "end_date"              => ["required", "date_format:Y-m-d H:i:s"],
            "machine_pressing_id"   => ["required", "exists:machine_pressing,machine_pressing_id"],
            "description"           => ["nullable", "string"],
            "action"                => ["nullable", "string"],
            "part_name"             => ["nullable", "string"],
            "part_qty"              => ["nullable", "integer"],
            "activity_status_code"  => ["nullable", 'in:Closed,Continued'],
            "activity_result"       => ["nullable", "string"],
            'updated_by'            => ['required', 'string'],
            'reason'                => ['required', 'string'],
        ];
    }
}
