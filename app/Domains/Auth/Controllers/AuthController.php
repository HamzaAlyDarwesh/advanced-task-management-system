<?php

namespace App\Domains\Auth\Controllers;

use App\Core\Abstracts\BaseController;
use App\Domains\Auth\Requests\LoginRequest;
use App\Domains\Auth\Requests\RegisterRequest;
use App\Domains\Auth\Resources\AuthResource;
use App\Domains\Auth\Services\AuthService;
use Illuminate\Http\JsonResponse;

class AuthController extends BaseController
{
    public function __construct(
        protected AuthService $authService
    ) {}

    /**
     * Register a new user.
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $result = $this->authService->register($request);

            $authResource = new AuthResource($result['user']);

            return $this->createdResponse(
                $authResource,
                $this->getMessage('AUTH_REGISTER_SUCCESS')
            );

        } catch (\Exception $e) {
            return $this->serverErrorResponse(
                'Registration failed: '.$e->getMessage()
            );
        }
    }

    /**
     * Login a user.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $result = $this->authService->login($request);

            // Create resource with token
            $authResource = new AuthResource($result['user']);
            $authResource->token = $result['token'];

            return $this->successResponse(
                $authResource,
                $this->getMessage('AUTH_LOGIN_SUCCESS')
            );

        } catch (\Exception $e) {
            return $this->unauthorizedResponse(
                'Login failed: '.$e->getMessage()
            );
        }
    }

    /**
     * Logout the current user.
     */
    public function logout(): JsonResponse
    {
        try {
            $this->authService->logout();

            return $this->successResponse(
                null,
                $this->getMessage('AUTH_LOGOUT_SUCCESS')
            );

        } catch (\Exception $e) {
            return $this->serverErrorResponse(
                'Logout failed: '.$e->getMessage()
            );
        }
    }

    /**
     * Refresh the current user's token.
     */
    public function refresh(): JsonResponse
    {
        try {
            $result = $this->authService->refresh();

            // Create resource with new token
            $authResource = new AuthResource($result['user']);
            $authResource->token = $result['token'];

            return $this->successResponse(
                $authResource,
                $this->getMessage('AUTH_REFRESH_SUCCESS')
            );

        } catch (\Exception $e) {
            return $this->unauthorizedResponse(
                'Token refresh failed: '.$e->getMessage()
            );
        }
    }
}
