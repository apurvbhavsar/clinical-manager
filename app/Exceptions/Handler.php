<?php

namespace App\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

/**
 * Class Handler
 *
 * Central exception handler with standardized JSON responses for API requests.
 * Ensures consistent error format across the application.
 *
 * @package App\Exceptions
 */
class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        // Handle API exceptions with JSON responses
        $this->renderable(function (Throwable $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return $this->handleApiException($e);
            }
        });
    }

    /**
     * Handle API exceptions and return standardized JSON responses.
     *
     * @param  Throwable  $exception
     * @return JsonResponse|null
     */
    protected function handleApiException(Throwable $exception): ?JsonResponse
    {
        // Validation errors
        if ($exception instanceof ValidationException) {
            return $this->jsonResponse(
                'Validation failed',
                422,
                $exception->errors()
            );
        }

        // Authentication errors
        if ($exception instanceof AuthenticationException) {
            return $this->jsonResponse('Unauthenticated', 401);
        }

        // Authorization errors
        if ($exception instanceof AuthorizationException) {
            return $this->jsonResponse(
                'You are not authorized to perform this action',
                403
            );
        }

        // Model not found
        if ($exception instanceof ModelNotFoundException) {
            $model = class_basename($exception->getModel());
            return $this->jsonResponse("{$model} not found", 404);
        }

        // Route not found
        if ($exception instanceof NotFoundHttpException) {
            return $this->jsonResponse('Resource not found', 404);
        }

        // Method not allowed
        if ($exception instanceof MethodNotAllowedHttpException) {
            return $this->jsonResponse('Method not allowed', 405);
        }

        // Generic HTTP exceptions
        if ($exception instanceof HttpException) {
            return $this->jsonResponse(
                $exception->getMessage() ?: 'HTTP Error',
                $exception->getStatusCode()
            );
        }

        // Server errors (only in production, show details in debug mode)
        if (config('app.debug')) {
            return $this->jsonResponse(
                $exception->getMessage(),
                500,
                [
                    'exception' => get_class($exception),
                    'file' => $exception->getFile(),
                    'line' => $exception->getLine(),
                    'trace' => collect($exception->getTrace())->take(5)->toArray(),
                ]
            );
        }

        return $this->jsonResponse('Internal server error', 500);
    }

    /**
     * Create a standardized JSON error response.
     *
     * @param  string  $message
     * @param  int  $statusCode
     * @param  array|null  $errors
     * @return JsonResponse
     */
    protected function jsonResponse(
        string $message,
        int $statusCode,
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
}
