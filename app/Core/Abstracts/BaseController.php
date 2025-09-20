<?php

namespace App\Core\Abstracts;

use App\Core\Traits\ApiResponseTrait;
use App\Domains\UserManagement\Models\User;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

/**
 * Base Controller Abstract Class
 */
abstract class BaseController extends Controller
{
    use ApiResponseTrait;

    protected function getCurrentUser(): ?User
    {
        return Auth::user();
    }

    protected function isAdmin(): bool
    {
        $user = $this->getCurrentUser();

        return $user && $user->isAdmin();
    }

    protected function handleException(Exception $e, string $operation = 'operation'): JsonResponse
    {
        Log::error("Controller exception during {$operation}: ".$e->getMessage(), [
            'exception' => $e,
            'trace' => $e->getTraceAsString(),
        ]);

        if ($e instanceof AuthorizationException) {
            return $this->forbiddenResponse($e->getMessage());
        }

        if ($e instanceof ModelNotFoundException) {
            return $this->notFoundResponse('Resource not found.');
        }

        if ($e instanceof ValidationException) {
            return $this->validationErrorResponse($e->errors(), $e->getMessage());
        }

        return $this->serverErrorResponse(
            "Failed to {$operation}: ".$e->getMessage()
        );
    }
}
