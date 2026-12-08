<?php

namespace App\Http\Controllers\Api\Master;

use App\DTOs\Master\CustomerGroupMember\{CreateCustomerGroupMemberDTO, UpdateCustomerGroupMemberDTO};
use App\Exceptions\BadRequestException;
use App\Http\Controllers\Controller;
use App\Http\Requests\DeleteRequest;
use App\Http\Requests\Master\CustomerGroupMember\{CreateCustomerGroupMemberRequest, UpdateCustomerGroupMemberRequest};
use App\Services\Master\CustomerGroupMemberService;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

#[Group('Master|CustomerGroupMember', 'CustomerGroupMembers')]
class CustomerGroupMemberController extends Controller
{
    protected CustomerGroupMemberService $customerGroupMemberService;

    public function __construct(CustomerGroupMemberService $customerGroupMemberService)
    {
        $this->customerGroupMemberService = $customerGroupMemberService;
    }

    /**
     * GET /api/master/customer-group-members
     *
     * Behavior:
     *   - Return all customerGroupMember data
     *
     * Authentication:
     *   - Requires valid bearer Token
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $result = $this->customerGroupMemberService->all();

            return $this->jsonResponse(
                status: 'ok',
                message: 'CustomerGroupMember list retrieved successfully.',
                data: $result,
                code: 200
            );
        } catch (\Throwable $e) {
            $this->logError($e, 'CustomerGroupMemberController@index');

            return $this->jsonResponse(
                status: 'error',
                message: 'Failed to retrieve CustomerGroupMember list.',
                code: 500
            );
        }
    }

    /**
     * GET /api/master/customer-group-members/{id}
     *
     * Behavior:
     *   - Return single customerGroupMember data based on id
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
            $result = $this->customerGroupMemberService->find($id);

            return $this->jsonResponse(
                status: 'ok',
                message: 'CustomerGroupMember retrieved successfully.',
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
            $this->logError($e, 'CustomerGroupMemberController@show', ['id' => $id]);

            return $this->jsonResponse(
                status: 'error',
                message: 'Failed to retrieve CustomerGroupMember.',
                code: 500
            );
        }
    }

    /**
     * POST /api/master/customer-group-members
     *
     * Behavior:
     *   - Create single customerGroupMember data
     *
     * Authentication:
     *   - Requires valid bearer Token
     *
     * @param CreateCustomerGroupMemberRequest $request
     * @return JsonResponse
     */
    public function store(CreateCustomerGroupMemberRequest $request): JsonResponse
    {
        try {
            $dto = CreateCustomerGroupMemberDTO::fromRequest($request);
            $result = $this->customerGroupMemberService->create($dto);

            return $this->jsonResponse(
                status: 'ok',
                message: 'CustomerGroupMember created successfully.',
                data: $dto->toArray(),
                id: $result,
                code: 201
            );
        } catch (\Throwable $e) {
            $this->logError(
                $e,
                'CustomerGroupMemberController@store',
                ['payload' => $request->all()]
            );

            return $this->jsonResponse(
                status: 'error',
                message: 'Failed to create CustomerGroupMember.',
                code: 500
            );
        }
    }

    /**
     * PUT /api/master/customer-group-members/{id}
     *
     * Behavior:
     *   - Update single customerGroupMember data based on id
     *
     * @routeParam {id} required
     * @param UpdateCustomerGroupMemberRequest $request
     * @return JsonResponse
     */
    public function update(
        int $id,
        UpdateCustomerGroupMemberRequest $request
    ): JsonResponse {
        try {
            $dto = UpdateCustomerGroupMemberDTO::fromRequest($request);

            $this->customerGroupMemberService->update($id, $dto);

            return $this->jsonResponse(
                status: 'ok',
                message: 'CustomerGroupMember updated successfully.',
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
                'CustomerGroupMemberController@update',
                [
                    'id' => $id,
                    'payload' => $request->all(),
                ]
            );

            return $this->jsonResponse(
                status: 'error',
                message: 'Failed to update CustomerGroupMember.',
                code: 500
            );
        }
    }

    /**
     * DELETE /api/master/customer-group-members/{id}
     *
     * Behavior:
     *   - Delete single customerGroupMember data based on id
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
            $this->customerGroupMemberService->delete(
                $id,
                $request->toArray()
            );

            return $this->jsonResponse(
                status: 'ok',
                message: 'CustomerGroupMember deleted successfully.',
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
                'CustomerGroupMemberController@delete'
            );

            return $this->jsonResponse(
                status: 'error',
                message: 'Failed to delete CustomerGroupMember.',
                code: 500
            );
        }
    }

    /**
     * GET /api/master/customer-group-members/check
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
            $exists = $this->customerGroupMemberService->checkExist(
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
                'CustomerGroupMemberController@check',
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