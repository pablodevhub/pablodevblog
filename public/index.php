<?php

declare(strict_types=1);

// This entry point serves the PHP preview. The static export does not run it.
error_reporting(E_ALL);
ini_set('display_errors', '1');

$path = explode('?', $_SERVER['REQUEST_URI'] ?? '/', 2)[0];

// Let PHP's local preview server serve the same public assets as Apache.
if (PHP_SAPI === 'cli-server'
    && (preg_match('~^/assets/(?:(?!00000/)[0-9]{5}/)?[a-zA-Z0-9._-]+\.(?:avif|css|gif|ico|jpe?g|js|png|svg|webp|woff2)$~D', $path)
        || preg_match('~^/assets/(?!00000/)[0-9]{5}/[a-zA-Z0-9._-]+\.zip$~D', $path)
        || preg_match('~^/assets/icons/(?:icon-[a-z0-9-]+\.svg|icons\.css|bootstrap-icons-LICENSE\.txt)$~D', $path))
    && is_file(__DIR__ . $path)
) {
    return false;
}

try {
    require dirname(__DIR__) . '/app/bootstrap.php';

    $config = siteConfig();
    $pages = sitePages($config);
    $route = $path === '/index.php' ? '/' : rtrim($path, '/') . '/';
    $page = $pages[$route] ?? null;

    if ($page !== null && $route !== $path) {
        header('Location: ' . $route, true, 308);
        exit;
    }
    if ($page === null) {
        http_response_code(404);
        $page = ['view' => 'not-found', 'title' => 'Pagina non trovata', 'description' => ''];
    }

    header('Content-Type: text/html; charset=UTF-8');
    echo renderPage($route, $page, $config);
} catch (Throwable $error) {
    http_response_code(500);
    throw $error;
}
