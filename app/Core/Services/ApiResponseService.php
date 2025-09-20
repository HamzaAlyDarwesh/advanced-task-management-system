<?php

namespace App\Core\Services;

use App\Core\Constants\ApiResponseMessages;
use App\Core\Enums\ResponseType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

/**
 * ApiResponseService Class
 */
class ApiResponseService
{
    /**
     * Return a successful response
     */
    public function success(
        mixed $data = null,
        ?string $message = null,
        int $statusCode = Response::HTTP_OK,
        array $meta = []
    ): JsonResponse {
        $response = [
            'success' => true,
            'status' => ResponseType::SUCCESS->value,
            'message' => $message ?? ApiResponseMessages::OPERATION_SUCCESSFUL,
            'data' => $data,
        ];

        if (! empty($meta)) {
            $response['meta'] = $meta;
        }

        return response()->json($response, $statusCode);
    }

    /**
     * Return a created response
     */
    public function created(
        mixed $data = null,
        ?string $message = null,
        array $meta = []
    ): JsonResponse {
        return $this->success(
            $data,
            $message ?? ApiResponseMessages::OPERATION_SUCCESSFUL,
            Response::HTTP_CREATED,
            $meta
        );
    }

    /**
     * Return an error response
     */
    public function error(
        ?string $message = null,
        int $statusCode = Response::HTTP_INTERNAL_SERVER_ERROR,
        mixed $data = null,
        array $errors = []
    ): JsonResponse {
        $response = [
            'success' => false,
            'status' => ResponseType::ERROR->value,
            'message' => $message ?? ApiResponseMessages::INTERNAL_SERVER_ERROR,
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        if (! empty($errors)) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $statusCode);
    }

    /**
     * Return a validation error response
     */
    public function validationError(
        array $errors,
        ?string $message = null
    ): JsonResponse {
        return response()->json([
            'success' => false,
            'status' => ResponseType::VALIDATION_ERROR->value,
            'message' => $message ?? ApiResponseMessages::VALIDATION_FAILED,
            'errors' => $errors,
        ], Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    /**
     * Return an unauthorized response
     */
    public function unauthorized(
        ?string $message = null
    ): JsonResponse {
        return response()->json([
            'success' => false,
            'status' => ResponseType::UNAUTHORIZED->value,
            'message' => $message ?? ApiResponseMessages::UNAUTHORIZED,
        ], Response::HTTP_UNAUTHORIZED);
    }

    /**
     * Return a forbidden response
     */
    public function forbidden(
        ?string $message = null
    ): JsonResponse {
        return response()->json([
            'success' => false,
            'status' => ResponseType::FORBIDDEN->value,
            'message' => $message ?? ApiResponseMessages::FORBIDDEN,
        ], Response::HTTP_FORBIDDEN);
    }

    /**
     * Return a not found response
     */
    public function notFound(
        ?string $message = null
    ): JsonResponse {
        return response()->json([
            'success' => false,
            'status' => ResponseType::NOT_FOUND->value,
            'message' => $message ?? ApiResponseMessages::NOT_FOUND,
        ], Response::HTTP_NOT_FOUND);
    }

    /**
     * Return a bad request response
     */
    public function badRequest(
        ?string $message = null,
        mixed $data = null
    ): JsonResponse {
        $response = [
            'success' => false,
            'status' => ResponseType::BAD_REQUEST->value,
            'message' => $message ?? ApiResponseMessages::BAD_REQUEST,
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        return response()->json($response, Response::HTTP_BAD_REQUEST);
    }

    /**
     * Return a conflict response
     */
    public function conflict(
        ?string $message = null,
        mixed $data = null
    ): JsonResponse {
        $response = [
            'success' => false,
            'status' => ResponseType::CONFLICT->value,
            'message' => $message ?? ApiResponseMessages::CONFLICT,
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        return response()->json($response, Response::HTTP_CONFLICT);
    }

    /**
     * Return a server error response
     */
    public function serverError(
        ?string $message = null,
        mixed $data = null
    ): JsonResponse {
        $response = [
            'success' => false,
            'status' => ResponseType::SERVER_ERROR->value,
            'message' => $message ?? ApiResponseMessages::INTERNAL_SERVER_ERROR,
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        return response()->json($response, Response::HTTP_INTERNAL_SERVER_ERROR);
    }

    /**
     * Return a no content response
     */
    public function noContent(): JsonResponse
    {
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    /**
     * Return a paginated response
     */
    public function paginated(
        mixed $data,
        ?string $message = null,
        array $additionalMeta = []
    ): JsonResponse {
        $meta = array_merge([
            'total' => $data->total(),
            'count' => $data->count(),
            'per_page' => $data->perPage(),
            'current_page' => $data->currentPage(),
            'total_pages' => $data->lastPage(),
            'from' => $data->firstItem(),
            'to' => $data->lastItem(),
            'has_more_pages' => $data->hasMorePages(),
        ], $additionalMeta);

        return $this->success(
            $data->items(),
            $message ?? ApiResponseMessages::DATA_RETRIEVED,
            Response::HTTP_OK,
            $meta
        );
    }

    /**
     * Return a response with custom status type
     */
    public function custom(
        ResponseType $statusType,
        mixed $data = null,
        ?string $message = null,
        int $statusCode = Response::HTTP_OK,
        array $meta = []
    ): JsonResponse {
        $response = [
            'success' => $statusType === ResponseType::SUCCESS,
            'status' => $statusType->value,
            'message' => $message ?? ApiResponseMessages::OPERATION_SUCCESSFUL,
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        if (! empty($meta)) {
            $response['meta'] = $meta;
        }

        return response()->json($response, $statusCode);
    }

    /**
     * Get a message by key with optional parameters
     */
    public function getMessage(string $key, array $parameters = []): string
    {
        return ApiResponseMessages::get($key, $parameters);
    }
}
