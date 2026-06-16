<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;
use Throwable;

class DashboardController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly DashboardService $dashboardService
    ) {
    }

    #[OA\Get(
        path: '/api/v1/dashboard',
        tags: ['Dashboard'],
        summary: 'Get dashboard analytics',
        description: 'Return dashboard metrics including inventory, fridge health, alerts, and temperature statistics.',
        operationId: 'getDashboardAnalytics',
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Dashboard data retrieved successfully',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'total_blood_bags', type: 'integer', example: 120),
                        new OA\Property(property: 'available_by_blood_group', type: 'array', items: new OA\Items(type: 'object')),
                        new OA\Property(property: 'refrigerator_health_scores', type: 'array', items: new OA\Items(type: 'object')),
                        new OA\Property(property: 'critical_alerts_count', type: 'integer', example: 5),
                        new OA\Property(property: 'average_temperature_today', type: 'number', format: 'float', example: 4.2),
                        new OA\Property(property: 'total_expired_bags', type: 'integer', example: 3),
                        new OA\Property(property: 'active_refrigerators', type: 'integer', example: 8),
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
            new OA\Response(
                response: 500,
                description: 'Server error',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
        ]
    )]
    public function index(): JsonResponse
    {
        try {
            $dashboardData = $this->dashboardService->getDashboardData();

            return $this->successResponse(
                'Dashboard data retrieved successfully.',
                ['dashboard' => $dashboardData]
            );
        } catch (Throwable $exception) {
            report($exception);

            return $this->errorResponse('Something went wrong.', 500);
        }
    }
}
