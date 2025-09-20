<?php

namespace App\Domains\Auth\Services;

use App\Core\Abstracts\BaseService;
use App\Domains\Auth\Requests\LoginRequest;
use App\Domains\Auth\Requests\RegisterRequest;
use App\Domains\UserManagement\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthService extends BaseService
{
    /**
     * Register a new user.
     */
    public function register(RegisterRequest $request): array
    {
        $data = $request->getValidatedData();

        // Hash the password
        $data['password'] = Hash::make($data['password']);

        // Create the user
        $user = User::create($data);

        // Generate JWT token
        $token = JWTAuth::fromUser($user);

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    /**
     * Login a user.
     */
    public function login(LoginRequest $request): array
    {
        $credentials = $request->getCredentials();

        // Attempt to authenticate
        if (! $token = JWTAuth::attempt($credentials)) {
            throw new \Exception('Invalid credentials');
        }

        // Get the authenticated user
        $user = Auth::user();

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    /**
     * Logout the current user.
     */
    public function logout(): bool
    {
        JWTAuth::invalidate(JWTAuth::getToken());

        return true;
    }

    /**
     * Refresh the current user's token.
     */
    public function refresh(): array
    {
        $token = JWTAuth::refresh(JWTAuth::getToken());
        $user = Auth::user();

        return [
            'user' => $user,
            'token' => $token,
        ];
    }
}
