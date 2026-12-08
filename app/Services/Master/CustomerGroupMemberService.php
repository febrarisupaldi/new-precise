<?php

namespace App\Services\Master;


use App\Repositories\Master\CustomerGroupMember\CustomerGroupMemberRepository;
use App\DTOs\Master\CustomerGroupMember\CreateCustomerGroupMemberDTO;
use App\DTOs\Master\CustomerGroupMember\UpdateCustomerGroupMemberDTO;
use App\Exceptions\BadRequestException;
use Exception;
use Illuminate\Support\Facades\DB;

class CustomerGroupMemberService
{
    protected CustomerGroupMemberRepository $customerGroupMemberRepo;

    public function __construct(CustomerGroupMemberRepository $customerGroupMemberRepo)
    {
        $this->customerGroupMemberRepo = $customerGroupMemberRepo;
    }

    public function all(): object
    {
        return $this->customerGroupMemberRepo->all()->get();
    }

    public function find(mixed $id): ?object
    {
        return $this->customerGroupMemberRepo->find($id)->first();
    }

    public function create(CreateCustomerGroupMemberDTO $dto): mixed
    {
        $id = $this->customerGroupMemberRepo->insert($dto->toArray());

        if (!$id) {
            throw new Exception('Failed to create CustomerGroupMember');
        }

        return $id;
    }

    public function update(int $id, UpdateCustomerGroupMemberDTO $dto): void
    {
        DB::transaction(function () use ($id, $dto) {
            $exists = $this->customerGroupMemberRepo->find($id)->first();

            if (!$exists) {
                throw new BadRequestException('CustomerGroupMember not found', code: 404);
            }
            $this->customerGroupMemberRepo->setAuditSession($dto->toAuditArray());
            $success = $this->customerGroupMemberRepo->update($id, $dto->withoutAuditArray());

            if ($success === false) {
                throw new Exception('Failed to update CustomerGroupMember');
            }
        });
    }

    public function delete(int $id, array $data): void
    {
        DB::transaction(function () use ($id, $data) {
            $exists = $this->customerGroupMemberRepo->find($id)->first();

            if (!$exists) {
                throw new BadRequestException('CustomerGroupMember not found', code: 404);
            }
            $this->customerGroupMemberRepo->setAuditSession($data);
            $success = $this->customerGroupMemberRepo->delete($id);

            if ($success === false) {
                throw new Exception('Failed to delete CustomerGroupMember');
            }
        });
    }

    public function checkExist(array $conditions): bool
    {
        return $this->customerGroupMemberRepo->exists($conditions);
    }
}
