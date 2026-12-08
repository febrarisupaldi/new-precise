<?php

namespace App\Repositories\Master\CustomerGroupMember;

use App\Database\Schema\Table;
use App\Repositories\BaseRepository;

class CustomerGroupMemberRepository extends BaseRepository
{
    protected Table $table;

    public function __construct()
    {
        $this->table = table("master", "customer_group_members");
    }
}
