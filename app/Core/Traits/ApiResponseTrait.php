<?php

namespace App\Core\Traits;

use App\Core\Services\ApiResponseService;
use Illuminate\Http\JsonResponse;

trait ApiResponseTrait
{
    protected ApiResponseService $apiResponseService;

    /**
     * Initialize the API response service
     */
    protected function initApiResponseService(): void
    {
        if (! isset($this->apiResponseService)) {
            $this->apiResponseService = app(ApiResponseService::class);
        }
    }

    /**
     * Return a success JSON response.
     */
    protected function successResponse($data = null, ?string $message = null, int $code = 200, array $meta = []): JsonResponse
    {
        $this->initApiResponseService();

        return $this->apiResponseService->success($data, $message, $code, $meta);
    }

    /**
     * Return a created JSON response.
     */
    protected function createdResponse($data = null, ?string $message = null, array $meta = []): JsonResponse
    {
        $this->initApiResponseService();

        return $this->apiResponseService->created($data, $message, $meta);
    }

    /**
     * Return an error JSON response.
     */
    protected function errorResponse(?string $message = null, int $code = 400, $data = null, array $errors = []): JsonResponse
    {
        $this->initApiResponseService();

        return $this->apiResponseService->error($message, $code, $data, $errors);
    }

    /**
     * Return a validation error JSON response.
     */
    protected function validationErrorResponse($errors, ?string $message = null): JsonResponse
    {
        $this->initApiResponseService();

        return $this->apiResponseService->validationError($errors, $message);
    }

    /**
     * Return a not found JSON response.
     */
    protected function notFoundResponse(?string $message = null): JsonResponse
    {
        $this->initApiResponseService();

        return $this->apiResponseService->notFound($message);
    }

    /**
     * Return an unauthorized JSON response.
     */
    protected function unauthorizedResponse(?string $message = null): JsonResponse
    {
        $this->initApiResponseService();

        return $this->apiResponseService->unauthorized($message);
    }

    /**
     * Return a forbidden JSON response.
     */
    protected function forbiddenResponse(?string $message = null): JsonResponse
    {
        $this->initApiResponseService();

        return $this->apiResponseService->forbidden($message);
    }

    /**
     * Return a bad request JSON response.
     */
    protected function badRequestResponse(?string $message = null, $data = null): JsonResponse
    {
        $this->initApiResponseService();

        return $this->apiResponseService->badRequest($message, $data);
    }

    /**
     * Return a conflict JSON response.
     */
    protected function conflictResponse(?string $message = null, $data = null): JsonResponse
    {
        $this->initApiResponseService();

        return $this->apiResponseService->conflict($message, $data);
    }

    /**
     * Return a server error JSON response.
     */
    protected function serverErrorResponse(?string $message = null, $data = null): JsonResponse
    {
        $this->initApiResponseService();

        return $this->apiResponseService->serverError($message, $data);
    }

    /**
     * Return a paginated JSON response.
     */
    protected function paginatedResponse($data, ?string $message = null, array $additionalMeta = []): JsonResponse
    {
        $this->initApiResponseService();

        return $this->apiResponseService->paginated($data, $message, $additionalMeta);
    }

    /**
     * Get a message by key with optional parameters
     */
    protected function getMessage(string $key, array $parameters = []): string
    {
        $this->initApiResponseService();

        return $this->apiResponseService->getMessage($key, $parameters);
    }
}
