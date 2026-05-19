<?php
/**
 * HarvestLink Backend — PHP/MySQL API
 * Main entry point for all requests
 */

// Load environment variables
require_once __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = new Dotenv(__DIR__);
$dotenv->load();

// Include database connection
require_once __DIR__ . '/bootstrap/database.php';

// Simple routing system
class Router {
    private $routes = [];
    private $dispatcher;

    public function __construct() {
        $this->setupRoutes();
    }

    private function setupRoutes() {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Remove base path if needed
        $basePath = '/harvestlink-backend-laravel/public';
        if (strpos($path, $basePath) === 0) {
            $path = substr($path, strlen($basePath));
        }

        // Route matching
        if ($path === '/api/health' && $method === 'GET') {
            return $this->callController('App\Http\Controllers\HealthController', 'check', []);
        }

        // Auth routes
        if (strpos($path, '/api/auth/') === 0) {
            $action = str_replace('/api/auth/', '', $path);
            $actionMap = [
                'send-otp' => 'sendOtp',
                'verify-otp' => 'verifyOtp',
                'register' => 'register',
                'login' => 'login',
                'refresh-token' => 'refreshToken',
                'logout' => 'logout',
            ];
            
            if (isset($actionMap[$action])) {
                return $this->callController('App\Http\Controllers\AuthController', $actionMap[$action], []);
            }
        }

        // Farmer routes
        if (strpos($path, '/api/farmer/') === 0) {
            $this->handleRoute($path, $method, 'App\Http\Controllers\FarmerController');
        }

        // Customer routes
        if (strpos($path, '/api/customer/') === 0) {
            $this->handleRoute($path, $method, 'App\Http\Controllers\CustomerController');
        }

        // Payment routes
        if (strpos($path, '/api/payments/') === 0) {
            $this->handleRoute($path, $method, 'App\Http\Controllers\PaymentController');
        }

        // Review routes
        if (strpos($path, '/api/reviews') === 0) {
            $this->handleRoute($path, $method, 'App\Http\Controllers\ReviewController');
        }

        // Product routes
        if (strpos($path, '/api/products/') === 0) {
            $this->handleRoute($path, $method, 'App\Http\Controllers\ProductController');
        }

        // 404
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Route not found', 'code' => 404]);
        exit;
    }

    private function handleRoute($path, $method, $controller) {
        // Simple route parsing
        // For production, consider using a proper router library
        echo json_encode(['error' => 'Route handler not fully implemented', 'code' => 501]);
        exit;
    }

    private function callController($controller, $action, $params = []) {
        if (!class_exists($controller)) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode(['error' => "Controller not found: $controller"]);
            exit;
        }

        $instance = new $controller();
        if (!method_exists($instance, $action)) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode(['error' => "Action not found: $action"]);
            exit;
        }

        call_user_func_array([$instance, $action], $params);
    }
}

// Handle CORS preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header('Access-Control-Allow-Origin: ' . env('CORS_ORIGIN', '*'));
    header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    http_response_code(200);
    exit;
}

// Set response headers
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: ' . env('CORS_ORIGIN', '*'));
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Initialize router
$router = new Router();
