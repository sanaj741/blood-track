<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RefrigeratorRiskAnalysisResource;
use App\Services\RefrigeratorRiskAnalysisService;
use App\Traits\ApiResponseTrait;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;
use Throwable;

class RefrigeratorRiskAnalysisController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly RefrigeratorRiskAnalysisService $refrigeratorRiskAnalysisService
    ) {
    }

    #[OA\Get(
        path: '/api/v1/refrigerators/{id}/risk-analysis',
        tags: ['Refrigerator Risk Analysis'],
        summary: 'Get refrigerator risk analysis',
        description: 'Calculates risk metrics for the refrigerator using the most recent logged day.',
        operationId: 'getRefrigeratorRiskAnalysis',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Refrigerator ID', schema: new OA\Schema(type: 'integer'), example: 1),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Refrigerator risk analysis retrieved successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/RefrigeratorRiskAnalysisResponse')
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
            new OA\Response(
                response: 404,
                description: 'Refrigerator not found',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
            new OA\Response(
                response: 500,
                description: 'Server error',
                content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')
            ),
        ]
    )]
    public function show(int $id): JsonResponse
    {
        try {
            $analysis = $this->refrigeratorRiskAnalysisService->analyze($id);

            return $this->successResponse(
                'Refrigerator risk analysis retrieved successfully.',
                ['risk_analysis' => new RefrigeratorRiskAnalysisResource($analysis)]
            );
        } catch (ModelNotFoundException) {
            return $this->errorResponse('Refrigerator not found.', 404);
        } catch (Throwable $exception) {
            report($exception);

            return $this->errorResponse('Something went wrong.', 500);
        }
    }
}
