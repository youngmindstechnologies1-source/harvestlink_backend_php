<?php

namespace App\Http\Middleware;

class CORSMiddleware
{
    public function handle($request, $next)
    {
        $response = $next($request);

        $response->header('Access-Control-Allow-Origin', env('CORS_ORIGIN', '*'));
        $response->header('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, DELETE, OPTIONS');
        $response->header('Access-Control-Allow-Headers', 'Content-Type, Authorization');
        $response->header('Access-Control-Allow-Credentials', 'true');

        if ($request->getMethod() === 'OPTIONS') {
            return response()->json(null, 200)
                ->header('Access-Control-Allow-Origin', env('CORS_ORIGIN', '*'))
                ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, DELETE, OPTIONS')
                ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization');
        }

        return $response;
    }
}
