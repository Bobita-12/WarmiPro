<?php
// Direct API endpoint for eventos - bypass Laravel middleware
header('Content-Type: application/json; charset=UTF-8');

// Enable error reporting to logs
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Log all requests
$log_file = __DIR__ . '/../storage/logs/api-eventos.log';
$timestamp = date('[Y-m-d H:i:s]');
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
file_put_contents($log_file, "$timestamp $method $path\n", FILE_APPEND);

// Load Laravel
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';

// Resolve the app kernel
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

try {
    // Create a request from globals
    $request = Illuminate\Http\Request::capture();
    
    // Route based on method and path
    if ($method === 'POST' && strpos($path, '/api/eventos') === 0) {
        // CREATE - POST /api/eventos
        $controller = new \App\Http\Controllers\EventosController();
        $response = $controller->store($request);
        echo $response->getContent();
        http_response_code($response->getStatusCode());
        
    } elseif ($method === 'PUT' && preg_match('/\/api\/eventos\/(\d+)/', $path, $matches)) {
        // UPDATE - PUT /api/eventos/{id}
        $id = $matches[1];
        $controller = new \App\Http\Controllers\EventosController();
        $response = $controller->update($request, $id);
        echo $response->getContent();
        http_response_code($response->getStatusCode());
        
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Not found']);
    }
    
} catch (\Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
    file_put_contents($log_file, "$timestamp ERROR: {$e->getMessage()}\n", FILE_APPEND);
}
