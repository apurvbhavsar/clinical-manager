<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

/**
 * Trait ApiResponse
 *
 * Provides standardized JSON response methods for API controllers.
 * Follows DRY principle by centralizing response formatting.
 *
 * @package App\Traits
 */
trait ApiResponse
{
    /**
     * Return a success JSON response.
     *
     * @param  mixed  $data  The data to include in the response
     * @param  string  $message  A success message
     * @param  int  $statusCode  HTTP status code (default: 200)
     * @return \Illuminate\Http\JsonResponse
     */
    protected function successResponse(
        mixed $data = null,
        string $message = 'Operation successful',
        int $statusCode = 200
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }

    /**
     * Return an error JSON response.
     *
     * @param  string  $message  An error message
     * @param  int  $statusCode  HTTP status code (default: 400)
     * @param  array|null  $errors  Additional error details
     * @return \Illuminate\Http\JsonResponse
     */
    protected function errorResponse(
        string $message = 'Operation failed',
        int $statusCode = 400,
        ?array $errors = null
    ): JsonResponse {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $statusCode);
    }

    /**
     * Return a validation error response.
     *
     * @param  array  $errors  Validation errors
     * @param  string  $message  Error message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function validationErrorResponse(
        array $errors,
        string $message = 'Validation failed'
    ): JsonResponse {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], 422);
    }

    /**
     * Return a not found response.
     *
     * @param  string  $message  Error message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function notFoundResponse(
        string $message = 'Resource not found'
    ): JsonResponse {
        return $this->errorResponse($message, 404);
    }

    /**
     * Return an unauthorized response.
     *
     * @param  string  $message  Error message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function unauthorizedResponse(
        string $message = 'Unauthorized'
    ): JsonResponse {
        return $this->errorResponse($message, 401);
    }

    /**
     * Return a forbidden response.
     *
     * @param  string  $message  Error message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function forbiddenResponse(
        string $message = 'Forbidden'
    ): JsonResponse {
        return $this->errorResponse($message, 403);
    }

    /**
     * Return a created response.
     *
     * @param  mixed  $data  The created resource data
     * @param  string  $message  Success message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function createdResponse(
        mixed $data = null,
        string $message = 'Resource created successfully'
    ): JsonResponse {
        return $this->successResponse($data, $message, 201);
    }

    /**
     * Return a no content response.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function noContentResponse(): JsonResponse
    {
        return response()->json(null, 204);
    }
}

