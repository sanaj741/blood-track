<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ListTemperatureLogRequest;
use App\Http\Requests\StoreTemperatureLogRequest;
use App\Http\Resources\TemperatureLogResource;
use App\Services\TemperatureLogService;
use App\Traits\ApiResponseTrait;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;
use Throwable;

class TemperatureLogController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly TemperatureLogService $temperatureLogService
    ) {
    }

    #[OA\Post(
        path: '/api/v1/temperature-logs',
        tags: ['Temperature Logs'],
        summary: 'Store a temperature log',
        operationId: 'storeTemperatureLog',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['refrigerator_id', 'temperature', 'recorded_at'],
                properties: [
                    new OA\Property(property: 'refrigerator_id', type: 'integer', example: 1),
                    new OA\Property(property: 'temperature', type: 'number', format: 'float', example: 4.5),
                    new OA\Property(property: 'recorded_at', type: 'string', format: 'date-time', example: '2026-06-16T10:30:00Z'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Temperature log created successfully', content: new OA\JsonContent(ref: '#/components/schemas/TemperatureLogSingleResponse')),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
            new OA\Response(response: 500, description: 'Server error', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public function store(StoreTemperatureLogRequest $request): JsonResponse
    {
        try {
            $temperatureLog = $this->temperatureLogService->create($request->validated());

            return $this->successResponse(
                'Temperature log created successfully.',
                ['temperature_log' => new TemperatureLogResource($temperatureLog)],
                201
            );
        } catch (Throwable $exception) {
            report($exception);

            return $this->errorResponse('Something went wrong.', 500);
        }
    }

    #[OA\Get(
        path: '/api/v1/temperature-logs',
        tags: ['Temperature Logs'],
        summary: 'List temperature logs',
        operationId: 'listTemperatureLogs',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'refrigerator_id', in: 'query', description: 'Filter by refrigerator', schema: new OA\Schema(type: 'integer'), example: 1),
            new OA\Parameter(name: 'start_date', in: 'query', description: 'Filter from date', schema: new OA\Schema(type: 'string', format: 'date'), example: '2026-06-01'),
            new OA\Parameter(name: 'end_date', in: 'query', description: 'Filter to date', schema: new OA\Schema(type: 'string', format: 'date'), example: '2026-06-30'),
            new OA\Parameter(name: 'sort_by', in: 'query', description: 'Sort field', schema: new OA\Schema(type: 'string', enum: ['id', 'temperature', 'recorded_at', 'created_at']), example: 'recorded_at'),
            new OA\Parameter(name: 'sort_direction', in: 'query', description: 'Sort direction', schema: new OA\Schema(type: 'string', enum: ['asc', 'desc']), example: 'desc'),
            new OA\Parameter(name: 'per_page', in: 'query', description: 'Items per page', schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100), example: 15),
            new OA\Parameter(name: 'page', in: 'query', description: 'Page number', schema: new OA\Schema(type: 'integer', minimum: 1), example: 1),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Temperature logs retrieved successfully', content: new OA\JsonContent(ref: '#/components/schemas/TemperatureLogCollectionResponse')),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
            new OA\Response(response: 500, description: 'Server error', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public function index(ListTemperatureLogRequest $request): JsonResponse
    {
        try {
            $temperatureLogs = $this->temperatureLogService->list($request->validated());

            return $this->successResponse(
                'Temperature logs retrieved successfully.',
                TemperatureLogResource::collection($temperatureLogs)->response()->getData(true)
            );
        } catch (Throwable $exception) {
            report($exception);

            return $this->errorResponse('Something went wrong.', 500);
        }
    }

    #[OA\Get(
        path: '/api/v1/refrigerators/{refrigerator}/temperature-logs',
        tags: ['Temperature Logs'],
        summary: 'Get refrigerator temperature history',
        operationId: 'refrigeratorTemperatureHistory',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'refrigerator', in: 'path', required: true, description: 'Refrigerator ID', schema: new OA\Schema(type: 'integer'), example: 1),
            new OA\Parameter(name: 'start_date', in: 'query', description: 'Filter from date', schema: new OA\Schema(type: 'string', format: 'date'), example: '2026-06-01'),
            new OA\Parameter(name: 'end_date', in: 'query', description: 'Filter to date', schema: new OA\Schema(type: 'string', format: 'date'), example: '2026-06-30'),
            new OA\Parameter(name: 'sort_by', in: 'query', description: 'Sort field', schema: new OA\Schema(type: 'string', enum: ['id', 'temperature', 'recorded_at', 'created_at']), example: 'recorded_at'),
            new OA\Parameter(name: 'sort_direction', in: 'query', description: 'Sort direction', schema: new OA\Schema(type: 'string', enum: ['asc', 'desc']), example: 'desc'),
            new OA\Parameter(name: 'per_page', in: 'query', description: 'Items per page', schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100), example: 15),
            new OA\Parameter(name: 'page', in: 'query', description: 'Page number', schema: new OA\Schema(type: 'integer', minimum: 1), example: 1),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Refrigerator temperature history retrieved successfully', content: new OA\JsonContent(ref: '#/components/schemas/TemperatureLogCollectionResponse')),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Refrigerator not found', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
            new OA\Response(response: 500, description: 'Server error', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public function history(ListTemperatureLogRequest $request, int $refrigerator): JsonResponse
    {
        try {
            $temperatureLogs = $this->temperatureLogService->refrigeratorHistory($refrigerator, $request->validated());

            return $this->successResponse(
                'Refrigerator temperature history retrieved successfully.',
                TemperatureLogResource::collection($temperatureLogs)->response()->getData(true)
            );
        } catch (ModelNotFoundException) {
            return $this->errorResponse('Refrigerator not found.', 404);
        } catch (Throwable $exception) {
            report($exception);

            return $this->errorResponse('Something went wrong.', 500);
        }
    }
}
