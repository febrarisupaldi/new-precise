<?php

namespace App\Services\Engineering;


use App\Repositories\Engineering\TechnicianActivity\TechnicianActivityRepository;
use App\DTOs\Engineering\TechnicianActivity\CreateTechnicianActivityDTO;
use App\DTOs\Engineering\TechnicianActivity\UpdateTechnicianActivityDTO;
use App\Exceptions\BadRequestException;
use Exception;
use Illuminate\Support\Facades\DB;

class TechnicianActivityService
{
    protected TechnicianActivityRepository $technicianactivityRepo;

    public function __construct(TechnicianActivityRepository $technicianactivityRepo)
    {
        $this->technicianactivityRepo = $technicianactivityRepo;
    }

    public function all(): object
    {
        return $this->technicianactivityRepo->all()->get();
    }

    public function find(mixed $id): ?object
    {
        return $this->technicianactivityRepo->find($id)->first();
    }

    public function create(CreateTechnicianActivityDTO $dto): mixed
    {
        $id = $this->technicianactivityRepo->insert($dto->toArray());

        if (!$id) {
            throw new Exception('Failed to create Technicianactivities');
        }

        return $id;
    }

    public function update(int $id, UpdateTechnicianActivityDTO $dto): void
    {
        DB::transaction(function () use ($id, $dto) {
            $exists = $this->technicianactivityRepo->find($id)->first();

            if (!$exists) {
                throw new BadRequestException('Technicianactivities not found', code: 404);
            }
            $this->technicianactivityRepo->setAuditSession($dto->toAuditArray());
            $success = $this->technicianactivityRepo->update($id, $dto->withoutAuditArray());

            if ($success === false) {
                throw new Exception('Failed to update Technicianactivities');
            }
        });
    }

    public function delete(int $id, array $data): void
    {
        DB::transaction(function () use ($id, $data) {
            $exists = $this->technicianactivityRepo->find($id)->first();

            if (!$exists) {
                throw new BadRequestException('Technicianactivities not found', code: 404);
            }
            $this->technicianactivityRepo->setAuditSession($data);
            $success = $this->technicianactivityRepo->delete($id);

            if ($success === false) {
                throw new Exception('Failed to delete Technician Activity');
            }
        });
    }

    public function checkExist(array $conditions): bool
    {
        return $this->technicianactivityRepo->exists($conditions);
    }
}
