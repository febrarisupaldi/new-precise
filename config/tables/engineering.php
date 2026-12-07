<?php

return [
    'machine_injection_activity' => [
        'table' => 'precise.machine_injection_activity',
        'primary_key' => 'machine_injection_activity_id',
        'default_alias' => 'mia',
        'columns' => [
            'machine_injection_activity_id',
            'machine_injection_id',
            'mold_injection_hd_id',
            'activity_date',
            'setter_mold_nik',
            'description'
        ],
        'exists' => []
    ],
    'machine_pressing_activity' => [
        'table' => 'precise.machine_pressing_activity',
        'primary_key' => 'machine_pressing_activity_id',
        'default_alias' => 'mpa',
        'columns' => [
            'machine_pressing_activity_id',
            'machine_pressing_id',
            'mold_pressing_hd_id',
            'activity_date',
            'trans_date',
            'shift',
            'activity_location',
            'setter_mold_nik',
            'machine_status_code',
            'mold_status_code',
            'description',
            'created_on',
            'created_by',
            'updated_on',
            'updated_by'
        ],
        'exists' => []
    ],
    'mold_pressing_activity' => [
        'table' => 'precise.mold_pressing_activity',
        'primary_key' => 'mold_pressing_activity_id',
        'default_alias' => 'mpa',
        'columns' => [
            'mold_pressing_activity_id',
            'mold_pressing_hd_id',
            'activity_date',
            'activity_type',
            'location',
            'description',
            'created_on',
            'created_by',
            'updated_on',
            'updated_by'
        ],
        'exists' => []
    ],
    'technician_activity' => [
        'table' => 'precise.technician_activity',
        'primary_key' => 'activity_id',
        'default_alias' => 'ta',
        'columns' => [
            'activity_id',
            'technician_id',
            'activity_type',
            'repair_request_id',
            'activity_date',
            'activity_shift',
            'start_date',
            'end_date',
            'machine_pressing_id',
            'description',
            'action',
            'part_name',
            'part_qty',
            'activity_status_code',
            'activity_result',
            'created_on',
            'created_by',
            'updated_on',
            'updated_by'
        ],
        'exists' => []
    ]
];
