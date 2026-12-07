<?php

namespace App\Http\Controllers\Api\Engineering;

use App\DTOs\Engineering\TechnicianActivity\{CreateTechnicianActivityDTO, UpdateTechnicianActivityDTO};
use App\Exceptions\BadRequestException;
use App\Http\Controllers\Controller;
use App\Http\Requests\DeleteRequest;
use App\Http\Requests\Engineering\Technicianactivities\UpdateTechnicianactivitiesRequest;
use App\Http\Requests\Engineering\TechnicianActivity\{CreateTechnicianActivityRequest, UpdateTechnicianActivityRequest};
use App\Services\Engineering\TechnicianActivityService;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

#[Group('Engineering|Technician Activity', 'Technician Activities')]
class TechnicianActivityController extends Controller
{
    protected TechnicianActivityService $technicianActivityService;

    public function __construct(TechnicianActivityService $technicianActivityService)
    {
        $this->technicianActivityService = $technicianActivityService;
    }

    /**
     * GET /api/engineering/technician-activities
     *
     * Behavior:
     *   - Return all technicianactivities data
     *
     * Authentication:
     *   - Requires valid bearer Token
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $result = $this->technicianActivityService->all();

            return $this->jsonResponse(
                status: 'ok',
                message: 'Technicianactivities list retrieved successfully.',
                data: $result,
                code: 200
            );
        } catch (\Throwable $e) {
            $this->logError($e, 'Technician Activity Controller@index');

            return $this->jsonResponse(
                status: 'error',
                message: 'Failed to retrieve Technician activities list.',
                code: 500
            );
        }
    }

    /**
     * GET /api/engineering/technician-activities/{id}
     *
     * Behavior:
     *   - Return single technician activity data based on id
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
            $result = $this->technicianActivityService->find($id);

            return $this->jsonResponse(
                status: 'ok',
                message: 'Technician activities retrieved successfully.',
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
            $this->logError($e, 'TechnicianactivitiesController@show', ['id' => $id]);

            return $this->jsonResponse(
                status: 'error',
                message: 'Failed to retrieve Technicianactivities.',
                code: 500
            );
        }
    }

    /**
     * POST /api/engineering/technician-activities
     *
     * Behavior:
     *   - Create single technicianactivity data
     *
     * Authentication:
     *   - Requires valid bearer Token
     *
     * @param CreateTechnicianActivityRequest $request
     * @return JsonResponse
     */
    public function store(CreateTechnicianActivityRequest $request): JsonResponse
    {
        try {
            $dto = CreateTechnicianActivityDTO::fromRequest($request);
            $result = $this->technicianActivityService->create($dto);

            return $this->jsonResponse(
                status: 'ok',
                message: 'Technician activities created successfully.',
                data: $dto->toArray(),
                id: $result,
                code: 201
            );
        } catch (\Throwable $e) {
            $this->logError(
                $e,
                'TechnicianactivitiesController@store',
                ['payload' => $request->all()]
            );

            return $this->jsonResponse(
                status: 'error',
                message: 'Failed to create Technicianactivities.',
                code: 500
            );
        }
    }

    /**
     * PUT /api/engineering/technician-activities/{id}
     *
     * Behavior:
     *   - Update single technicianactivities data based on id
     *
     * @routeParam {id} required
     * @param UpdateTechnicianActivityRequest $request
     * @return JsonResponse
     */
    public function update(
        int $id,
        UpdateTechnicianActivityRequest $request
    ): JsonResponse {
        try {
            $dto = UpdateTechnicianActivityDTO::fromRequest($request);

            $this->technicianActivityService->update($id, $dto);

            return $this->jsonResponse(
                status: 'ok',
                message: 'Technicianactivities updated successfully.',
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
                'TechnicianactivitiesController@update',
                [
                    'id' => $id,
                    'payload' => $request->all(),
                ]
            );

            return $this->jsonResponse(
                status: 'error',
                message: 'Failed to update Technicianactivities.',
                code: 500
            );
        }
    }

    /**
     * DELETE /api/engineering/technician-activities/{id}
     *
     * Behavior:
     *   - Delete single technicianactivities data based on id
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
            $this->technicianActivityService->delete(
                $id,
                $request->toArray()
            );

            return $this->jsonResponse(
                status: 'ok',
                message: 'Technicianactivities deleted successfully.',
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
                'TechnicianactivitiesController@delete'
            );

            return $this->jsonResponse(
                status: 'error',
                message: 'Failed to delete Technicianactivities.',
                code: 500
            );
        }
    }

    /**
     * GET /api/engineering/technician-activities/check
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
            $exists = $this->technicianActivityService->checkExist(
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
                'TechnicianactivitiesController@check',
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
