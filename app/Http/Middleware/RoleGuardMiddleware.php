<?php

namespace App\Http\Middleware;

class RoleGuardMiddleware
{
    /**
     * Verify user has required role
     */
    public function handle($request, $next, $role)
    {
        if (!isset($request->userRole) || $request->userRole !== $role) {
            return response()->json([
                'error' => 'Unauthorized access',
                'code' => 403,
            ], 403);
        }

        return $next($request);
    }
}
