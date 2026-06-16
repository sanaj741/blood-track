<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ListBloodBagRequest;
use App\Http\Requests\StoreBloodBagRequest;
use App\Http\Requests\UpdateBloodBagRequest;
use App\Http\Resources\BloodBagResource;
use App\Services\BloodBagService;
use App\Traits\ApiResponseTrait;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;
use Throwable;

class BloodBagController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly BloodBagService $bloodBagService
    ) {
    }

    #[OA\Get(
        path: '/api/v1/blood-bags',
        tags: ['Blood Bags'],
        summary: 'List blood bags',
        operationId: 'listBloodBags',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'search', in: 'query', description: 'Search by bag number', schema: new OA\Schema(type: 'string'), example: 'BB-10001'),
            new OA\Parameter(name: 'blood_group', in: 'query', description: 'Filter by blood group', schema: new OA\Schema(type: 'string'), example: 'A+'),
            new OA\Parameter(name: 'status', in: 'query', description: 'Filter by status', schema: new OA\Schema(type: 'string', enum: ['available', 'reserved', 'dispatched', 'expired']), example: 'available'),
            new OA\Parameter(name: 'sort_by', in: 'query', description: 'Sort field', schema: new OA\Schema(type: 'string', enum: ['id', 'bag_number', 'blood_group', 'donor_name', 'collection_date', 'expiry_date', 'quantity_ml', 'status', 'created_at']), example: 'created_at'),
            new OA\Parameter(name: 'sort_direction', in: 'query', description: 'Sort direction', schema: new OA\Schema(type: 'string', enum: ['asc', 'desc']), example: 'desc'),
            new OA\Parameter(name: 'per_page', in: 'query', description: 'Items per page', schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100), example: 15),
            new OA\Parameter(name: 'page', in: 'query', description: 'Page number', schema: new OA\Schema(type: 'integer', minimum: 1), example: 1),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Blood bags retrieved successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/BloodBagCollectionResponse')
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error',
                content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')
            ),
            new OA\Response(
                response: 500,
                description: 'Server error',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
        ]
    )]
    public function index(ListBloodBagRequest $request): JsonResponse
    {
        try {
            $bloodBags = $this->bloodBagService->list($request->validated());

            return $this->successResponse(
                'Blood bags retrieved successfully.',
                BloodBagResource::collection($bloodBags)->response()->getData(true)
            );
        } catch (Throwable $exception) {
            report($exception);

            return $this->errorResponse('Something went wrong.', 500);
        }
    }

    #[OA\Post(
        path: '/api/v1/blood-bags',
        tags: ['Blood Bags'],
        summary: 'Create a blood bag',
        operationId: 'createBloodBag',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['refrigerator_id', 'bag_number', 'blood_group', 'donor_name', 'collection_date', 'expiry_date', 'quantity_ml', 'status'],
                properties: [
                    new OA\Property(property: 'refrigerator_id', type: 'integer', example: 1),
                    new OA\Property(property: 'bag_number', type: 'string', example: 'BB-10001'),
                    new OA\Property(property: 'blood_group', type: 'string', example: 'A+'),
                    new OA\Property(property: 'donor_name', type: 'string', example: 'John Donor'),
                    new OA\Property(property: 'collection_date', type: 'string', format: 'date', example: '2026-06-10'),
                    new OA\Property(property: 'expiry_date', type: 'string', format: 'date', example: '2026-07-10'),
                    new OA\Property(property: 'quantity_ml', type: 'integer', example: 450),
                    new OA\Property(property: 'status', type: 'string', enum: ['available', 'reserved', 'dispatched', 'expired'], example: 'available'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Blood bag created successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/BloodBagSingleResponse')
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error',
                content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')
            ),
            new OA\Response(
                response: 500,
                description: 'Server error',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
        ]
    )]
    public function store(StoreBloodBagRequest $request): JsonResponse
    {
        try {
            $bloodBag = $this->bloodBagService->create($request->validated());

            return $this->successResponse(
                'Blood bag created successfully.',
                ['blood_bag' => new BloodBagResource($bloodBag)],
                201
            );
        } catch (Throwable $exception) {
            report($exception);

            return $this->errorResponse('Something went wrong.', 500);
        }
    }

    #[OA\Get(
        path: '/api/v1/blood-bags/{blood_bag}',
        tags: ['Blood Bags'],
        summary: 'Get a blood bag',
        operationId: 'showBloodBag',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'blood_bag', in: 'path', required: true, description: 'Blood bag ID', schema: new OA\Schema(type: 'integer'), example: 1),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Blood bag retrieved successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/BloodBagSingleResponse')
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
            new OA\Response(
                response: 404,
                description: 'Blood bag not found',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
            new OA\Response(
                response: 500,
                description: 'Server error',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
        ]
    )]
    public function show(int $blood_bag): JsonResponse
    {
        try {
            $bloodBag = $this->bloodBagService->getById($blood_bag);

            return $this->successResponse(
                'Blood bag retrieved successfully.',
                ['blood_bag' => new BloodBagResource($bloodBag)]
            );
        } catch (ModelNotFoundException) {
            return $this->errorResponse('Blood bag not found.', 404);
        } catch (Throwable $exception) {
            report($exception);

            return $this->errorResponse('Something went wrong.', 500);
        }
    }

    #[OA\Put(
        path: '/api/v1/blood-bags/{blood_bag}',
        tags: ['Blood Bags'],
        summary: 'Update a blood bag',
        operationId: 'updateBloodBag',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'blood_bag', in: 'path', required: true, description: 'Blood bag ID', schema: new OA\Schema(type: 'integer'), example: 1),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'refrigerator_id', type: 'integer', example: 1),
                    new OA\Property(property: 'bag_number', type: 'string', example: 'BB-10001'),
                    new OA\Property(property: 'blood_group', type: 'string', example: 'A+'),
                    new OA\Property(property: 'donor_name', type: 'string', example: 'John Donor'),
                    new OA\Property(property: 'collection_date', type: 'string', format: 'date', example: '2026-06-10'),
                    new OA\Property(property: 'expiry_date', type: 'string', format: 'date', example: '2026-07-10'),
                    new OA\Property(property: 'quantity_ml', type: 'integer', example: 500),
                    new OA\Property(property: 'status', type: 'string', enum: ['available', 'reserved', 'dispatched', 'expired'], example: 'reserved'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Blood bag updated successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/BloodBagSingleResponse')
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
            new OA\Response(
                response: 404,
                description: 'Blood bag not found',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error',
                content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')
            ),
            new OA\Response(
                response: 500,
                description: 'Server error',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
        ]
    )]
    public function update(UpdateBloodBagRequest $request, int $blood_bag): JsonResponse
    {
        try {
            $bloodBag = $this->bloodBagService->update($blood_bag, $request->validated());

            return $this->successResponse(
                'Blood bag updated successfully.',
                ['blood_bag' => new BloodBagResource($bloodBag)]
            );
        } catch (ModelNotFoundException) {
            return $this->errorResponse('Blood bag not found.', 404);
        } catch (Throwable $exception) {
            report($exception);

            return $this->errorResponse('Something went wrong.', 500);
        }
    }

    #[OA\Delete(
        path: '/api/v1/blood-bags/{blood_bag}',
        tags: ['Blood Bags'],
        summary: 'Delete a blood bag',
        operationId: 'deleteBloodBag',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'blood_bag', in: 'path', required: true, description: 'Blood bag ID', schema: new OA\Schema(type: 'integer'), example: 1),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Blood bag deleted successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Blood bag deleted successfully.'),
                        new OA\Property(property: 'status', type: 'integer', example: 200),
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(type: 'string'), example: []),
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
            new OA\Response(
                response: 404,
                description: 'Blood bag not found',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
            new OA\Response(
                response: 500,
                description: 'Server error',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
        ]
    )]
    public function destroy(int $blood_bag): JsonResponse
    {
        try {
            $this->bloodBagService->delete($blood_bag);

            return $this->successResponse('Blood bag deleted successfully.');
        } catch (ModelNotFoundException) {
            return $this->errorResponse('Blood bag not found.', 404);
        } catch (Throwable $exception) {
            report($exception);

            return $this->errorResponse('Something went wrong.', 500);
        }
    }
}
