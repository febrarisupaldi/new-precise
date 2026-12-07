<?php

namespace App\Repositories\Engineering\MachineInjectionActivity;

use App\Database\Schema\Table;
use App\Repositories\BaseRepository;

class MachineInjectionActivityRepository extends BaseRepository
{
    protected Table $table;

    public function __construct()
    {
        $this->table = table("engineering", "machine_injection_activity");
    }
}
