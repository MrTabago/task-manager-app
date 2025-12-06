<?php
/**
 * Task Manager API - Main Entry Point
 * PHP Backend for Task Manager Application
 */

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PATCH, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, user-id");
header("Content-Type: application/json");

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Load configuration and database
require_once 'config/database.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/TaskController.php';

// Get the request URI and method
$request_uri = $_SERVER['REQUEST_URI'];
$request_method = $_SERVER['REQUEST_METHOD'];

// Remove query string and get clean path
$uri = parse_url($request_uri, PHP_URL_PATH);

// Remove /backend from path if present
$uri = str_replace('/backend', '', $uri);

// Remove index.php from path if present
$uri = str_replace('/index.php', '', $uri);

// Remove /task-manager-php from path if present
$uri = str_replace('/task-manager-php', '', $uri);

// Trim trailing slashes
$uri = rtrim($uri, '/');

// If empty, set to root
if (empty($uri)) {
    $uri = '/';
}

// Initialize database
$database = new Database();
$db = $database->getConnection();

// Initialize controllers
$authController = new AuthController($db);
$taskController = new TaskController($db);

// Route handling
try {
    // Root route
    if ($uri === '/' || $uri === '') {
        echo json_encode([
            'message' => 'Task Manager API - PHP Backend',
            'version' => '1.0.0',
            'endpoints' => [
                'auth' => [
                    'signup' => 'POST /auth/signup',
                    'login' => 'POST /auth/login'
                ],
                'tasks' => [
                    'create' => 'POST /tasks',
                    'getAll' => 'GET /tasks',
                    'complete' => 'PATCH /tasks/{id}/complete',
                    'delete' => 'DELETE /tasks/{id}'
                ]
            ]
        ]);
        exit();
    }

    // Authentication routes
    if ($uri === '/auth/signup' && $request_method === 'POST') {
        $authController->signup();
        exit();
    }

    if ($uri === '/auth/login' && $request_method === 'POST') {
        $authController->login();
        exit();
    }

    // Task routes
    if ($uri === '/tasks') {
        if ($request_method === 'POST') {
            $taskController->createTask();
        } elseif ($request_method === 'GET') {
            $taskController->getUserTasks();
        } else {
            http_response_code(405);
            echo json_encode([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }
        exit();
    }

    // Complete task route: PATCH /tasks/{id}/complete
    if (preg_match('/^\/tasks\/(\d+)\/complete$/', $uri, $matches)) {
        if ($request_method === 'PATCH') {
            $taskController->completeTask($matches[1]);
        } else {
            http_response_code(405);
            echo json_encode([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }
        exit();
    }

    // Delete task route: DELETE /tasks/{id}
    if (preg_match('/^\/tasks\/(\d+)$/', $uri, $matches)) {
        if ($request_method === 'DELETE') {
            $taskController->deleteTask($matches[1]);
        } else {
            http_response_code(405);
            echo json_encode([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
        }
        exit();
    }

    // 404 - Route not found
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'message' => 'Route not found: ' . $uri
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Server error',
        'error' => $e->getMessage()
    ]);
}
?>