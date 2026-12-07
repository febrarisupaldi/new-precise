<?php

namespace App\Repositories\Master\CustomerGroup;

use App\Database\Schema\Table;
use App\Repositories\BaseRepository;

class CustomerGroupRepository extends BaseRepository
{
    protected Table $table;

    public function __construct()
    {
        $this->table = table("master", "customer_group");
    }
}
