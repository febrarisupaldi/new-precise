<?php

namespace App\Http\Controllers\Api\Engineering;

use App\DTOs\Engineering\MachineInjectionActivity\{CreateMachineInjectionActivityDTO, UpdateMachineInjectionActivityDTO};
use App\Exceptions\BadRequestException;
use App\Http\Controllers\Controller;
use App\Http\Requests\DeleteRequest;
use App\Http\Requests\Engineering\MachineInjectionActivity\{CreateMachineInjectionActivityRequest, UpdateMachineInjectionActivityRequest};
use App\Services\Engineering\MachineInjectionActivityService;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

#[Group('Engineering|MachineInjectionActivity', 'MachineInjectionActivities')]
class MachineInjectionActivityController extends Controller
{
    protected MachineInjectionActivityService $machineInjectionActivityService;

    public function __construct(MachineInjectionActivityService $machineInjectionActivityService)
    {
        $this->machineInjectionActivityService = $machineInjectionActivityService;
    }

    /**
     * GET /api/engineering/machine-injection-activities
     *
     * Behavior:
     *   - Return all machineInjectionactivities data
     *
     * Authentication:
     *   - Requires valid bearer Token
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $result = $this->machineInjectionActivityService->all();

            return $this->jsonResponse(
                status: 'ok',
                message: 'MachineInjectionactivities list retrieved successfully.',
                data: $result,
                code: 200
            );
        } catch (\Throwable $e) {
            $this->logError($e, 'MachineInjectionactivitiesController@index');

            return $this->jsonResponse(
                status: 'error',
                message: 'Failed to retrieve MachineInjectionactivities list.',
                code: 500
            );
        }
    }

    /**
     * GET /api/engineering/machine-injection-activities/{id}
     *
     * Behavior:
     *   - Return single machineInjectionactivities data based on id
     *
     * Authentication:
     *   - Requires valid bearer Token
     *
     * @routeParam {id} required
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        try {
            $result = $this->machineInjectionActivityService->find($id);

            return $this->jsonResponse(
                status: 'ok',
                message: 'MachineInjectionactivities retrieved successfully.',
                data: $result,
                code: 200
            );
        } catch (BadRequestException $e) {
            return $this->jsonResponse(
                status: 'fail',
                message: $e->getMessage(),
                code: 404
            );
        } catch (\Throwable $e) {
            $this->logError($e, 'MachineInjectionactivitiesController@show', ['id' => $id]);

            return $this->jsonResponse(
                status: 'error',
                message: 'Failed to retrieve MachineInjectionactivities.',
                code: 500
            );
        }
    }

    /**
     * POST /api/engineering/machine-injection-activities
     *
     * Behavior:
     *   - Create single machineInjectionactivities data
     *
     * Authentication:
     *   - Requires valid bearer Token
     *
     * @param CreateMachineInjectionActivityRequest $request
     * @return JsonResponse
     */
    public function store(CreateMachineInjectionActivityRequest $request): JsonResponse
    {
        try {
            $dto = CreateMachineInjectionActivityDTO::fromRequest($request);
            $result = $this->machineInjectionActivityService->create($dto);

            return $this->jsonResponse(
                status: 'ok',
                message: 'MachineInjectionactivities created successfully.',
                data: $dto->toArray(),
                id: $result,
                code: 201
            );
        } catch (\Throwable $e) {
            $this->logError(
                $e,
                'MachineInjectionactivitiesController@store',
                ['payload' => $request->all()]
            );

            return $this->jsonResponse(
                status: 'error',
                message: 'Failed to create MachineInjectionactivities.',
                code: 500
            );
        }
    }

    /**
     * PUT /api/engineering/machine-injection-activities/{id}
     *
     * Behavior:
     *   - Update single machineInjectionactivities data based on id
     *
     * @routeParam {id} required
     * @param UpdateMachineInjectionActivityRequest $request
     * @return JsonResponse
     */
    public function update(
        int $id,
        UpdateMachineInjectionActivityRequest $request
    ): JsonResponse {
        try {
            $dto = UpdateMachineInjectionActivityDTO::fromRequest($request);

            $this->machineInjectionActivityService->update($id, $dto);

            return $this->jsonResponse(
                status: 'ok',
                message: 'MachineInjectionactivities updated successfully.',
                id: $id,
                data: $dto->toArray(),
                code: 200
            );
        } catch (BadRequestException $e) {
            return $this->jsonResponse(
                status: 'fail',
                message: $e->getMessage(),
                code: 404
            );
        } catch (\Throwable $e) {
            $this->logError(
                $e,
                'MachineInjectionactivitiesController@update',
                [
                    'id' => $id,
                    'payload' => $request->all(),
                ]
            );

            return $this->jsonResponse(
                status: 'error',
                message: 'Failed to update MachineInjectionactivities.',
                code: 500
            );
        }
    }

    /**
     * DELETE /api/engineering/machine-injection-activities/{id}
     *
     * Behavior:
     *   - Delete single machineInjectionactivities data based on id
     *
     * @routeParam {id} required
     * @param DeleteRequest $request
     * @return JsonResponse
     */
    public function delete(
        int $id,
        DeleteRequest $request
    ): JsonResponse {
        try {
            $this->machineInjectionActivityService->delete(
                $id,
                $request->toArray()
            );

            return $this->jsonResponse(
                status: 'ok',
                message: 'MachineInjectionactivities deleted successfully.',
                data: $request->toArray(),
                id: $id,
                code: 200
            );
        } catch (BadRequestException $e) {
            return $this->jsonResponse(
                status: 'fail',
                message: $e->getMessage(),
                code: 400
            );
        } catch (\Throwable $e) {
            $this->logError(
                $e,
                'MachineInjectionactivitiesController@delete'
            );

            return $this->jsonResponse(
                status: 'error',
                message: 'Failed to delete MachineInjectionactivities.',
                code: 500
            );
        }
    }

    /**
     * GET /api/engineering/machine-injection-activities/check
     *
     * Behavior:
     *   - Check if data already exists
     *
     * Query Parameters:
     *   - columns[] required
     *   - values[] required
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function check(Request $request): JsonResponse
    {
        try {
            $exists = $this->machineInjectionActivityService->checkExist(
                $request->query()
            );

            return $this->jsonResponse(
                status: 'ok',
                message: 'Check completed.',
                data: [
                    'exists' => $exists,
                ],
                code: 200
            );
        } catch (\Throwable $e) {
            $this->logError(
                $e,
                'MachineInjectionactivitiesController@check',
                ['query' => $request->query()]
            );

            return $this->jsonResponse(
                status: 'error',
                message: 'Failed to perform check.',
                code: 500
            );
        }
    }
}
