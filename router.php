<?php
declare(strict_types=1);

/**
 * Router for PHP built-in development server (`php -S 127.0.0.1:8080 router.php`).
 */
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$diskFile = __DIR__ . str_replace('/', DIRECTORY_SEPARATOR, $uri);

// Block internal application folders from direct access
if (preg_match('#^/(config|includes|pages|storage)(/|$)#', $uri)) {
    http_response_code(403);
    exit('403 Forbidden');
}

if ($uri !== '/' && is_file($diskFile)) {
    return false;
}

require __DIR__ . '/index.php';
