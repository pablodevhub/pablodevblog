<?php

declare(strict_types=1);

// This entry point serves the PHP preview. The static export does not run it.
error_reporting(E_ALL);
ini_set('display_errors', '1');

$path = explode('?', $_SERVER['REQUEST_URI'] ?? '/', 2)[0];
require dirname(__DIR__) . '/app/bootstrap.php';

// Let PHP's local preview server serve the same public assets as Apache.
if (PHP_SAPI === 'cli-server' && str_starts_with($path, assetPath(''))) {
    $file = substr($path, strlen(assetPath('')));
    if (isPublicAsset($file) && is_file(assetFile($file))) {
        return false;
    }
}

try {
    $config = siteConfig();
    $pages = sitePages($config);
    $route = $path === '/index.php' ? '/' : rtrim($path, '/') . '/';
    $page = $pages[$route] ?? null;

    if ($page !== null && $route !== $path) {
        header('Location: ' . $route, true, 308);
        exit;
    }
    if (($page['view'] ?? '') === 'redirect') {
        header('Location: ' . $page['target'], true, 301);
        exit;
    }
    if ($page === null) {
        http_response_code(404);
        $page = notFoundPage(isset($pages['/strumenti/']));
    }

    header('Content-Type: text/html; charset=UTF-8');
    echo renderPage($route, $page, $config);
} catch (Throwable $error) {
    http_response_code(500);
    throw $error;
}
