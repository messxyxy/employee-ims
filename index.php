<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/routes/router.php';

$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');

// Support both mod_rewrite (REQUEST_URI) and query string fallback (?url=)
if (!empty($_GET['url'])) {
    $path = trim($_GET['url'], '/');
} else {
    $requestUri = $_SERVER['REQUEST_URI'];
    $path = str_replace($basePath, '', parse_url($requestUri, PHP_URL_PATH));
    $path = trim($path, '/');
}

if ($path === '' || $path === 'index.php') $path = 'dashboard';

$method = $_SERVER['REQUEST_METHOD'];

Router::dispatch($path, $method);

