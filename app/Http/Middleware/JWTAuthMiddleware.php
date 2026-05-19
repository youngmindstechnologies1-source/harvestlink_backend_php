<?php

namespace App\Http\Middleware;

use App\Services\JWTService;

class JWTAuthMiddleware
{
    protected $jwtService;

    public function __construct(JWTService $jwtService)
    {
        $this->jwtService = $jwtService;
    }

    /**
     * Handle authentication
     */
    public function handle($request, $next)
    {
        // Get token from Authorization header
        $authHeader = $request->header('Authorization');
        
        if (!$authHeader || !str_starts_with($authHeader, 'Bearer ')) {
            return $this->respondUnauthorized('Authorization header missing or invalid format');
        }

        $token = substr($authHeader, 7);

        $decoded = $this->jwtService->verifyToken($token);

        if (!$decoded) {
            return $this->respondUnauthorized('Invalid or expired token');
        }

        // Attach user info to request
        $request->userId = $decoded->userId;
        $request->userRole = $decoded->role;

        return $next($request);
    }

    /**
     * Return unauthorized response
     */
    private function respondUnauthorized($message)
    {
        return response()->json([
            'error' => $message,
            'code' => 401,
        ], 401);
    }
}
