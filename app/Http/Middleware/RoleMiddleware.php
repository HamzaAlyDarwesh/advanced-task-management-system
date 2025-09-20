<?php

namespace App\Http\Middleware;

use App\Core\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role)
    {
        $user = auth()->user();

        if (! $user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Authentication required',
            ], 401);
        }

        // Check if user has the required role
        $requiredRole = UserRole::from($role);

        if ($user->role !== $requiredRole) {
            return response()->json([
                'status' => 'error',
                'message' => 'Insufficient permissions',
                'required_role' => $role,
                'user_role' => $user->role->value,
            ], 403);
        }

        return $next($request);
    }
}
