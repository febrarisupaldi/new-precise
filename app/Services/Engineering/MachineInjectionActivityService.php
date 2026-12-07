<?php

namespace App\Services\Engineering;


use App\Repositories\Engineering\MachineInjectionActivity\MachineInjectionActivityRepository;
use App\DTOs\Engineering\MachineInjectionActivity\CreateMachineInjectionActivityDTO;
use App\DTOs\Engineering\MachineInjectionActivity\UpdateMachineInjectionActivityDTO;
use App\Exceptions\BadRequestException;
use Exception;
use Illuminate\Support\Facades\DB;

class MachineInjectionActivityService
{
    protected MachineInjectionActivityRepository $machineInjectionActivityRepo;

    public function __construct(MachineInjectionActivityRepository $machineInjectionActivityRepo)
    {
        $this->machineInjectionActivityRepo = $machineInjectionActivityRepo;
    }

    public function all(): object
    {
        return $this->machineInjectionActivityRepo->all()->get();
    }

    public function find(mixed $id): ?object
    {
        return $this->machineInjectionActivityRepo->find($id)->first();
    }

    public function create(CreateMachineInjectionActivityDTO $dto): mixed
    {
        $id = $this->machineInjectionActivityRepo->insert($dto->toArray());

        if (!$id) {
            throw new Exception('Failed to create MachineInjectionactivities');
        }

        return $id;
    }

    public function update(int $id, UpdateMachineInjectionActivityDTO $dto): void
    {
        DB::transaction(function () use ($id, $dto) {
            $exists = $this->machineInjectionActivityRepo->find($id)->first();

            if (!$exists) {
                throw new BadRequestException('MachineInjectionactivities not found', code: 404);
            }
            $this->machineInjectionActivityRepo->setAuditSession($dto->toAuditArray());
            $success = $this->machineInjectionActivityRepo->update($id, $dto->withoutAuditArray());

            if ($success === false) {
                throw new Exception('Failed to update MachineInjectionactivities');
            }
        });
    }

    public function delete(int $id, array $data): void
    {
        DB::transaction(function () use ($id, $data) {
            $exists = $this->machineInjectionActivityRepo->find($id)->first();

            if (!$exists) {
                throw new BadRequestException('MachineInjectionactivities not found', code: 404);
            }
            $this->machineInjectionActivityRepo->setAuditSession($data);
            $success = $this->machineInjectionActivityRepo->delete($id);

            if ($success === false) {
                throw new Exception('Failed to delete MachineInjectionActivity');
            }
        });
    }

    public function checkExist(array $conditions): bool
    {
        return $this->machineInjectionActivityRepo->exists($conditions);
    }
}
