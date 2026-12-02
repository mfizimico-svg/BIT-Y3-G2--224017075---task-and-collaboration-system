<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require dirname(__DIR__) . '/src/Support/autoload.php';

use App\Controllers\ApiController;
use App\Controllers\AuthController;
use App\Controllers\CommentController;
use App\Controllers\DashboardController;
use App\Controllers\HomeController;
use App\Controllers\ProjectController;
use App\Controllers\TaskController;
use App\Controllers\UserController;

$BASE = '/collaboration-system/public';

$uri  = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($uri, PHP_URL_PATH) ?: '/';

if ($BASE !== '' && str_starts_with($path, $BASE)) {
    $path = substr($path, strlen($BASE));
}

$path = rtrim($path, '/');
if ($path === '' || $path === '/index.php') {
    $path = '/';
}

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

$routes = [
    // Public Homepage & Authenticated Dashboard
    '/'                 => ['GET' => [HomeController::class, 'index']],
    '/home'             => ['GET' => [HomeController::class, 'index']],
    '/dashboard'        => ['GET' => [DashboardController::class, 'index']],

    // Authentication
    '/login'            => [
        'GET'  => [AuthController::class, 'showLogin'],
        'POST' => [AuthController::class, 'login'],
    ],
    '/register'         => [
        'GET'  => [AuthController::class, 'showRegister'],
        'POST' => [AuthController::class, 'register'],
    ],
    '/logout'           => [
        'GET'  => [AuthController::class, 'logout'],
        'POST' => [AuthController::class, 'logout'],
    ],

    // Projects CRUD
    '/projects'         => ['GET'  => [ProjectController::class, 'index']],
    '/projects/show'    => ['GET'  => [ProjectController::class, 'show']],
    '/projects/save'    => ['POST' => [ProjectController::class, 'save']],
    '/projects/delete'  => ['POST' => [ProjectController::class, 'delete']],

    // Tasks CRUD
    '/tasks'            => ['GET'  => [TaskController::class, 'index']],
    '/tasks/show'       => ['GET'  => [TaskController::class, 'show']],
    '/tasks/save'       => ['POST' => [TaskController::class, 'save']],
    '/tasks/delete'     => ['POST' => [TaskController::class, 'delete']],

    // Comments
    '/comments/store'   => ['POST' => [CommentController::class, 'store']],
    '/comments/delete'  => ['POST' => [CommentController::class, 'delete']],

    // Users CRUD (Admin)
    '/users'            => ['GET'  => [UserController::class, 'index']],
    '/users/save'       => ['POST' => [UserController::class, 'save']],
    '/users/delete'     => ['POST' => [UserController::class, 'delete']],

    // JSON API Endpoints (AJAX / Fetch)
    '/api/search'       => ['GET'  => [ApiController::class, 'search']],
    '/api/tasks/status' => ['POST' => [ApiController::class, 'updateTaskStatus']],
    '/api/stats'        => ['GET'  => [ApiController::class, 'stats']],
];

if (!isset($routes[$path])) {
    http_response_code(404);
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><title>404 Not Found — TaskFlow</title>
    <style>body{font-family:system-ui,-apple-system,sans-serif;text-align:center;padding:4rem 1rem;background:#f8fafc;color:#0f172a;}
    .box{max-width:460px;margin:0 auto;background:#fff;padding:2.5rem;border-radius:16px;border:1px solid #e2e8f0;box-shadow:0 10px 25px rgba(15,23,42,.06);}
    a{display:inline-block;margin-top:1rem;color:#4f46e5;text-decoration:none;font-weight:600;}</style>
    </head><body><div class="box"><h1>404 — Page Not Found</h1><p>The requested route was not found.</p><a href="' . $BASE . '/">Return to Dashboard</a></div></body></html>';
    exit;
}

$handler = $routes[$path][$method] ?? null;
if (!$handler) {
    http_response_code(405);
    exit("Method {$method} not allowed for route {$path}.");
}

[$class, $action] = $handler;
(new $class())->$action();
