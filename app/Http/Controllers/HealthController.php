<?php

namespace App\Http\Controllers;

class HealthController
{
    /**
     * GET /api/health
     * Health check endpoint
     */
    public function check()
    {
        return $this->jsonResponse([
            'status' => 'ok',
            'service' => 'HarvestLink API',
            'version' => '1.0.0',
            'timestamp' => date('c'),
            'environment' => env('APP_ENV'),
        ], 200);
    }

    protected function jsonResponse($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
