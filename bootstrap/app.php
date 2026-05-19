<?php

// Load environment variables
require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = new \Dotenv\Dotenv(dirname(__DIR__));
$dotenv->load();

// Bootstrap database connection
require_once __DIR__ . '/database.php';

// Register service providers and initialize app
class Application
{
    private $routes = [];
    private $middleware = [];

    public function __construct()
    {
        $this->registerMiddleware();
        $this->registerRoutes();
    }

    private function registerMiddleware()
    {
        // Register global middleware
        require_once __DIR__ . '/middleware.php';
    }

    private function registerRoutes()
    {
        // Register API routes
        require_once __DIR__ . '/../routes/api.php';
    }

    public function handleRequest()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $path = str_replace('/api', '', $path);

        // Handle CORS preflight
        if ($method === 'OPTIONS') {
            http_response_code(200);
            die();
        }

        // Route matching logic here
        // This would be expanded into a full router
    }
}

// Initialize and return app instance
return new Application();
