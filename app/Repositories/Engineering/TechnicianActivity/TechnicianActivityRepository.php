<?php

namespace App\Repositories\Engineering\TechnicianActivity;

use App\Database\Schema\Table;
use App\Repositories\BaseRepository;

class TechnicianActivityRepository extends BaseRepository
{
    protected Table $table;

    public function __construct()
    {
        $this->table = table("engineering", "technician_activities");
    }
}
