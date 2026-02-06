<?php

/**
 * API Entry Point
 * 
 * All requests route through this file
 */

// Bootstrap application
$config = require __DIR__ . '/../bootstrap.php';

// Initialize dependencies
$database = new Core\Database($config['database']);
$request = new Core\Request();
$response = new Core\Response();
$router = new Core\Router();

// Load routes
$routes = require __DIR__ . '/../routes.php';

// Register routes
foreach ($routes as $method => $endpoints) {
    foreach ($endpoints as $path => $handler) {
        $router->register($method, $path, $handler);
    }
}

// Get current request method and path
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$basePath = str_replace('public/index.php', '', $_SERVER['SCRIPT_NAME']);
$path = str_replace($basePath, '', $path);

// Route the request
try {
    $router->dispatch($method, $path, $request, $response, $database);
} catch (\Exception $e) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => $config['debug'] ? $e->getMessage() : 'Internal server error',
        'errors' => [],
    ]);
}
