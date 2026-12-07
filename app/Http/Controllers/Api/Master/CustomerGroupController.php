<?php

namespace App\Http\Controllers\Api\Master;

use App\DTOs\Master\CustomerGroup\{CreateCustomerGroupDTO, UpdateCustomerGroupDTO};
use App\Exceptions\BadRequestException;
use App\Http\Controllers\Controller;
use App\Http\Requests\DeleteRequest;
use App\Http\Requests\Master\CustomerGroup\{CreateCustomerGroupRequest, UpdateCustomerGroupRequest};
use App\Services\Master\CustomerGroupService;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

#[Group('Master|CustomerGroup', 'CustomerGroups')]
class CustomerGroupController extends Controller
{
    protected CustomerGroupService $customerGroupService;

    public function __construct(CustomerGroupService $customerGroupService)
    {
        $this->customerGroupService = $customerGroupService;
    }

    /**
     * GET /api/master/customer-groups
     *
     * Behavior:
     *   - Return all customerGroup data
     *
     * Authentication:
     *   - Requires valid bearer Token
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $result = $this->customerGroupService->all();

            return $this->jsonResponse(
                status: 'ok',
                message: 'CustomerGroup list retrieved successfully.',
                data: $result,
                code: 200
            );
        } catch (\Throwable $e) {
            $this->logError($e, 'CustomerGroupController@index');

            return $this->jsonResponse(
                status: 'error',
                message: 'Failed to retrieve CustomerGroup list.',
                code: 500
            );
        }
    }

    /**
     * GET /api/master/customer-groups/{id}
     *
     * Behavior:
     *   - Return single customerGroup data based on id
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
            $result = $this->customerGroupService->find($id);

            return $this->jsonResponse(
                status: 'ok',
                message: 'CustomerGroup retrieved successfully.',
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
            $this->logError($e, 'CustomerGroupController@show', ['id' => $id]);

            return $this->jsonResponse(
                status: 'error',
                message: 'Failed to retrieve CustomerGroup.',
                code: 500
            );
        }
    }

    /**
     * POST /api/master/customer-groups
     *
     * Behavior:
     *   - Create single customerGroup data
     *
     * Authentication:
     *   - Requires valid bearer Token
     *
     * @param CreateCustomerGroupRequest $request
     * @return JsonResponse
     */
    public function store(CreateCustomerGroupRequest $request): JsonResponse
    {
        try {
            $dto = CreateCustomerGroupDTO::fromRequest($request);
            $result = $this->customerGroupService->create($dto);

            return $this->jsonResponse(
                status: 'ok',
                message: 'CustomerGroup created successfully.',
                data: $dto->toArray(),
                id: $result,
                code: 201
            );
        } catch (\Throwable $e) {
            $this->logError(
                $e,
                'CustomerGroupController@store',
                ['payload' => $request->all()]
            );

            return $this->jsonResponse(
                status: 'error',
                message: 'Failed to create CustomerGroup.',
                code: 500
            );
        }
    }

    /**
     * PUT /api/master/customer-groups/{id}
     *
     * Behavior:
     *   - Update single customerGroup data based on id
     *
     * @routeParam {id} required
     * @param UpdateCustomerGroupRequest $request
     * @return JsonResponse
     */
    public function update(
        int $id,
        UpdateCustomerGroupRequest $request
    ): JsonResponse {
        try {
            $dto = UpdateCustomerGroupDTO::fromRequest($request);

            $this->customerGroupService->update($id, $dto);

            return $this->jsonResponse(
                status: 'ok',
                message: 'CustomerGroup updated successfully.',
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
                'CustomerGroupController@update',
                [
                    'id' => $id,
                    'payload' => $request->all(),
                ]
            );

            return $this->jsonResponse(
                status: 'error',
                message: 'Failed to update CustomerGroup.',
                code: 500
            );
        }
    }

    /**
     * DELETE /api/master/customer-groups/{id}
     *
     * Behavior:
     *   - Delete single customerGroup data based on id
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
            $this->customerGroupService->delete(
                $id,
                $request->toArray()
            );

            return $this->jsonResponse(
                status: 'ok',
                message: 'CustomerGroup deleted successfully.',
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
                'CustomerGroupController@delete'
            );

            return $this->jsonResponse(
                status: 'error',
                message: 'Failed to delete CustomerGroup.',
                code: 500
            );
        }
    }

    /**
     * GET /api/master/customer-groups/check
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
            $exists = $this->customerGroupService->checkExist(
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
                'CustomerGroupController@check',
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