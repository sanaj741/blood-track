<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Auth',
    description: 'Authentication endpoints'
)]
#[OA\Tag(
    name: 'Blood Bags',
    description: 'Blood bag management endpoints'
)]
#[OA\Tag(
    name: 'Temperature Logs',
    description: 'Temperature log management endpoints'
)]
#[OA\Tag(
    name: 'Refrigerator Risk Analysis',
    description: 'Refrigerator temperature risk analysis endpoints'
)]
#[OA\Schema(
    schema: 'User',
    type: 'object',
    required: ['id', 'name', 'email', 'role'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'John Doe'),
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'john@example.com'),
        new OA\Property(property: 'role', type: 'string', enum: ['admin', 'staff', 'monitoring_user'], example: 'staff'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ]
)]
#[OA\Schema(
    schema: 'RefrigeratorSummary',
    type: 'object',
    required: ['id', 'name'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Refrigerator 1'),
        new OA\Property(property: 'location', type: 'string', nullable: true, example: 'Main Blood Bank'),
    ]
)]
#[OA\Schema(
    schema: 'BloodBag',
    type: 'object',
    required: ['id', 'refrigerator_id', 'bag_number', 'blood_group', 'donor_name', 'collection_date', 'expiry_date', 'quantity_ml', 'status'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'refrigerator_id', type: 'integer', example: 1),
        new OA\Property(property: 'bag_number', type: 'string', example: 'BB-10001'),
        new OA\Property(property: 'blood_group', type: 'string', example: 'A+'),
        new OA\Property(property: 'donor_name', type: 'string', example: 'John Donor'),
        new OA\Property(property: 'collection_date', type: 'string', format: 'date', example: '2026-06-10'),
        new OA\Property(property: 'expiry_date', type: 'string', format: 'date', example: '2026-07-10'),
        new OA\Property(property: 'quantity_ml', type: 'integer', example: 450),
        new OA\Property(property: 'status', type: 'string', enum: ['available', 'reserved', 'dispatched', 'expired'], example: 'available'),
        new OA\Property(property: 'refrigerator', ref: '#/components/schemas/RefrigeratorSummary'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ]
)]
#[OA\Schema(
    schema: 'TemperatureLog',
    type: 'object',
    required: ['id', 'refrigerator_id', 'temperature', 'recorded_at'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'refrigerator_id', type: 'integer', example: 1),
        new OA\Property(property: 'temperature', type: 'number', format: 'float', example: 4.5),
        new OA\Property(property: 'recorded_at', type: 'string', format: 'date-time', example: '2026-06-16T10:30:00Z'),
        new OA\Property(property: 'refrigerator', ref: '#/components/schemas/RefrigeratorSummary'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ]
)]
#[OA\Schema(
    schema: 'RefrigeratorRiskAnalysis',
    type: 'object',
    required: ['refrigerator_id', 'analysis_date', 'daily_average_temperature', 'highest_temperature', 'lowest_temperature', 'unsafe_minutes', 'risk_percentage'],
    properties: [
        new OA\Property(property: 'refrigerator_id', type: 'integer', example: 1),
        new OA\Property(property: 'analysis_date', type: 'string', format: 'date', nullable: true, example: '2026-06-16'),
        new OA\Property(property: 'daily_average_temperature', type: 'number', format: 'float', example: 5.25),
        new OA\Property(property: 'highest_temperature', type: 'number', format: 'float', example: 8.5),
        new OA\Property(property: 'lowest_temperature', type: 'number', format: 'float', example: 3.8),
        new OA\Property(property: 'unsafe_minutes', type: 'integer', example: 45),
        new OA\Property(property: 'risk_percentage', type: 'number', format: 'float', example: 37.5),
    ]
)]
#[OA\Schema(
    schema: 'AuthResponse',
    type: 'object',
    required: ['message', 'status', 'data'],
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'Login successful.'),
        new OA\Property(property: 'status', type: 'integer', example: 200),
        new OA\Property(
            property: 'data',
            type: 'object',
            required: ['token_type', 'token', 'user'],
            properties: [
                new OA\Property(property: 'token_type', type: 'string', example: 'Bearer'),
                new OA\Property(property: 'token', type: 'string', example: '1|plain-text-token'),
                new OA\Property(property: 'user', ref: '#/components/schemas/User'),
            ]
        ),
    ]
)]
#[OA\Schema(
    schema: 'BloodBagSingleResponse',
    type: 'object',
    required: ['message', 'status', 'data'],
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'Blood bag created successfully.'),
        new OA\Property(property: 'status', type: 'integer', example: 201),
        new OA\Property(
            property: 'data',
            type: 'object',
            required: ['blood_bag'],
            properties: [
                new OA\Property(property: 'blood_bag', ref: '#/components/schemas/BloodBag'),
            ]
        ),
    ]
)]
#[OA\Schema(
    schema: 'BloodBagCollectionResponse',
    type: 'object',
    required: ['message', 'status', 'data'],
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'Blood bags retrieved successfully.'),
        new OA\Property(property: 'status', type: 'integer', example: 200),
        new OA\Property(
            property: 'data',
            type: 'object',
            properties: [
                new OA\Property(
                    property: 'data',
                    type: 'array',
                    items: new OA\Items(ref: '#/components/schemas/BloodBag')
                ),
                new OA\Property(
                    property: 'links',
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'first', type: 'string', nullable: true, example: 'http://localhost/api/blood-bags?page=1'),
                        new OA\Property(property: 'last', type: 'string', nullable: true, example: 'http://localhost/api/blood-bags?page=1'),
                        new OA\Property(property: 'prev', type: 'string', nullable: true, example: null),
                        new OA\Property(property: 'next', type: 'string', nullable: true, example: null),
                    ]
                ),
                new OA\Property(
                    property: 'meta',
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'current_page', type: 'integer', example: 1),
                        new OA\Property(property: 'from', type: 'integer', nullable: true, example: 1),
                        new OA\Property(property: 'last_page', type: 'integer', example: 1),
                        new OA\Property(property: 'path', type: 'string', example: 'http://localhost/api/blood-bags'),
                        new OA\Property(property: 'per_page', type: 'integer', example: 15),
                        new OA\Property(property: 'to', type: 'integer', nullable: true, example: 15),
                        new OA\Property(property: 'total', type: 'integer', example: 1),
                    ]
                ),
            ]
        ),
    ]
)]
#[OA\Schema(
    schema: 'ErrorResponse',
    type: 'object',
    required: ['message', 'status'],
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'Something went wrong.'),
        new OA\Property(property: 'status', type: 'integer', example: 500),
    ]
)]
#[OA\Schema(
    schema: 'ValidationErrorResponse',
    type: 'object',
    required: ['message', 'status', 'errors'],
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'The given data was invalid.'),
        new OA\Property(property: 'status', type: 'integer', example: 422),
        new OA\Property(
            property: 'errors',
            type: 'object',
            additionalProperties: new OA\AdditionalProperties(
                type: 'array',
                items: new OA\Items(type: 'string')
            )
        ),
    ]
)]
#[OA\Schema(
    schema: 'TemperatureLogSingleResponse',
    type: 'object',
    required: ['message', 'status', 'data'],
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'Temperature log created successfully.'),
        new OA\Property(property: 'status', type: 'integer', example: 201),
        new OA\Property(
            property: 'data',
            type: 'object',
            required: ['temperature_log'],
            properties: [
                new OA\Property(property: 'temperature_log', ref: '#/components/schemas/TemperatureLog'),
            ]
        ),
    ]
)]
#[OA\Schema(
    schema: 'TemperatureLogCollectionResponse',
    type: 'object',
    required: ['message', 'status', 'data'],
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'Temperature logs retrieved successfully.'),
        new OA\Property(property: 'status', type: 'integer', example: 200),
        new OA\Property(
            property: 'data',
            type: 'object',
            properties: [
                new OA\Property(
                    property: 'data',
                    type: 'array',
                    items: new OA\Items(ref: '#/components/schemas/TemperatureLog')
                ),
                new OA\Property(
                    property: 'links',
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'first', type: 'string', nullable: true, example: 'http://localhost/api/temperature-logs?page=1'),
                        new OA\Property(property: 'last', type: 'string', nullable: true, example: 'http://localhost/api/temperature-logs?page=1'),
                        new OA\Property(property: 'prev', type: 'string', nullable: true, example: null),
                        new OA\Property(property: 'next', type: 'string', nullable: true, example: null),
                    ]
                ),
                new OA\Property(
                    property: 'meta',
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'current_page', type: 'integer', example: 1),
                        new OA\Property(property: 'from', type: 'integer', nullable: true, example: 1),
                        new OA\Property(property: 'last_page', type: 'integer', example: 1),
                        new OA\Property(property: 'path', type: 'string', example: 'http://localhost/api/temperature-logs'),
                        new OA\Property(property: 'per_page', type: 'integer', example: 15),
                        new OA\Property(property: 'to', type: 'integer', nullable: true, example: 15),
                        new OA\Property(property: 'total', type: 'integer', example: 1),
                    ]
                ),
            ]
        ),
    ]
)]
#[OA\Schema(
    schema: 'RefrigeratorRiskAnalysisResponse',
    type: 'object',
    required: ['message', 'status', 'data'],
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'Refrigerator risk analysis retrieved successfully.'),
        new OA\Property(property: 'status', type: 'integer', example: 200),
        new OA\Property(
            property: 'data',
            type: 'object',
            required: ['risk_analysis'],
            properties: [
                new OA\Property(property: 'risk_analysis', ref: '#/components/schemas/RefrigeratorRiskAnalysis'),
            ]
        ),
    ]
)]
class SwaggerDocumentation
{
}
