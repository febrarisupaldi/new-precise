<?php

namespace App\Services\Master;


use App\Repositories\Master\CustomerGroup\CustomerGroupRepository;
use App\DTOs\Master\CustomerGroup\CreateCustomerGroupDTO;
use App\DTOs\Master\CustomerGroup\UpdateCustomerGroupDTO;
use App\Exceptions\BadRequestException;
use Exception;
use Illuminate\Support\Facades\DB;

class CustomerGroupService
{
    protected CustomerGroupRepository $customerGroupRepo;

    public function __construct(CustomerGroupRepository $customerGroupRepo)
    {
        $this->customerGroupRepo = $customerGroupRepo;
    }

    public function all(): object
    {
        return $this->customerGroupRepo->all()->get();
    }

    public function find(mixed $id): ?object
    {
        return $this->customerGroupRepo->find($id)->first();
    }

    public function create(CreateCustomerGroupDTO $dto): mixed
    {
        $id = $this->customerGroupRepo->insert($dto->toArray());

        if (!$id) {
            throw new Exception('Failed to create CustomerGroup');
        }

        return $id;
    }

    public function update(int $id, UpdateCustomerGroupDTO $dto): void
    {
        DB::transaction(function () use ($id, $dto) {
            $exists = $this->customerGroupRepo->find($id)->first();

            if (!$exists) {
                throw new BadRequestException('CustomerGroup not found', code: 404);
            }
            $this->customerGroupRepo->setAuditSession($dto->toAuditArray());
            $success = $this->customerGroupRepo->update($id, $dto->withoutAuditArray());

            if ($success === false) {
                throw new Exception('Failed to update CustomerGroup');
            }
        });
    }

    public function delete(int $id, array $data): void
    {
        DB::transaction(function () use ($id, $data) {
            $exists = $this->customerGroupRepo->find($id)->first();

            if (!$exists) {
                throw new BadRequestException('CustomerGroup not found', code: 404);
            }
            $this->customerGroupRepo->setAuditSession($data);
            $success = $this->customerGroupRepo->delete($id);

            if ($success === false) {
                throw new Exception('Failed to delete CustomerGroup');
            }
        });
    }

    public function checkExist(array $conditions): bool
    {
        return $this->customerGroupRepo->exists($conditions);
    }
}
