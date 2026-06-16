<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponseTrait
{
    protected function successResponse(string $message, array $data = [], int $status = 200): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'status' => $status,
            'data' => $data,
        ], $status);
    }

    protected function errorResponse(string $message, int $status): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'status' => $status,
        ], $status);
    }
}
