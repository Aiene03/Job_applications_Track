<?php
/**
 * Job Application Tracker - Entry Point
 * All requests are routed through this file
 */

// Define base path
define('BASE_PATH', dirname(__DIR__));

// Load configuration
require_once BASE_PATH . '/config/config.php';

// Start session
session_name(SESSION_NAME);
session_start();

// Autoload classes
spl_autoload_register(function ($class) {
    $paths = [
        BASE_PATH . '/app/core/',
        BASE_PATH . '/app/models/',
        BASE_PATH . '/app/controllers/'
    ];

    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Initialize Router
$router = new Router();

// Define routes
// Auth routes
$router->add('', ['controller' => 'Auth', 'action' => 'login']);
$router->add('auth/login', ['controller' => 'Auth', 'action' => 'login']);
$router->add('auth/do-login', ['controller' => 'Auth', 'action' => 'doLogin']);
$router->add('auth/register', ['controller' => 'Auth', 'action' => 'register']);
$router->add('auth/do-register', ['controller' => 'Auth', 'action' => 'doRegister']);
$router->add('auth/logout', ['controller' => 'Auth', 'action' => 'logout']);

// Dashboard routes
$router->add('dashboard', ['controller' => 'Dashboard', 'action' => 'index']);

// Application routes
$router->add('applications', ['controller' => 'Application', 'action' => 'index']);
$router->add('applications/create', ['controller' => 'Application', 'action' => 'create']);
$router->add('applications/store', ['controller' => 'Application', 'action' => 'store']);
$router->add('applications/edit/{id:\d+}', ['controller' => 'Application', 'action' => 'edit']);
$router->add('applications/update/{id:\d+}', ['controller' => 'Application', 'action' => 'update']);
$router->add('applications/delete/{id:\d+}', ['controller' => 'Application', 'action' => 'delete']);
$router->add('applications/update-status/{id:\d+}', ['controller' => 'Application', 'action' => 'updateStatus']);

// Job Search routes
$router->add('jobs', ['controller' => 'JobSearch', 'action' => 'index']);
$router->add('jobs/search', ['controller' => 'JobSearch', 'action' => 'search']);
$router->add('jobs/import', ['controller' => 'JobSearch', 'action' => 'import']);
$router->add('jobs/details', ['controller' => 'JobSearch', 'action' => 'details']);

// Get the URL from the query string or parse from REQUEST_URI
$url = $_GET['url'] ?? '';

// If no URL parameter, try to parse from REQUEST_URI
if (empty($url)) {
    $requestUri = $_SERVER['REQUEST_URI'];
    // Remove query string
    $requestUri = strtok($requestUri, '?');
    // Remove base path
    $basePath = '/job_Application/public/';
    if (strpos($requestUri, $basePath) === 0) {
        $url = substr($requestUri, strlen($basePath));
    } else {
        $basePath = '/job_Application/';
        if (strpos($requestUri, $basePath) === 0) {
            $url = substr($requestUri, strlen($basePath));
            // Remove 'public/' if present
            if (strpos($url, 'public/') === 0) {
                $url = substr($url, 7);
            }
        }
    }
}

// Remove index.php if present
$url = str_replace('index.php', '', $url);
$url = trim($url, '/');

// DEBUG: Uncomment to see what URL is being processed
// echo "DEBUG URL: '" . $url . "'<br>";
// echo "REQUEST_URI: " . $_SERVER['REQUEST_URI'] . "<br>";
// exit;

// Dispatch the request
try {
    $router->dispatch($url);
} catch (Exception $e) {
    // Log error in development
    if (error_reporting() !== 0) {
        error_log($e->getMessage());
    }

    // Show 404 page with debug info in development
    http_response_code(404);
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Page Not Found - ' . APP_NAME . '</title>
        <link rel="stylesheet" href="' . APP_URL . '/public/css/style.css">
    </head>
    <body>
        <div class="min-h-screen flex items-center justify-center">
            <div class="text-center">
                <h1 class="text-2xl font-bold mb-4">404 - Page Not Found</h1>
                <p class="text-muted mb-6">The page you are looking for does not exist.</p>
                <p class="text-muted mb-2"><small>Debug - URL: "' . htmlspecialchars($url) . '"</small></p>
                <p class="text-muted mb-6"><small>Error: ' . htmlspecialchars($e->getMessage()) . '</small></p>
                <a href="' . APP_URL . '/public/index.php" class="btn btn-primary">Go to Home</a>
            </div>
        </div>
    </body>
    </html>';
}
