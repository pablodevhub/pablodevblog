<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit(1);
}
require dirname(__DIR__) . '/app/bootstrap.php';
$dist = dirname(__DIR__) . '/dist';
$host = parse_url(siteConfig()['url'], PHP_URL_HOST);
if (!$host || !is_file("$dist/.nojekyll") || !is_file("$dist/sitemap.xml")) {
    fwrite(STDERR, "Verifica SITE_URL e genera la build prima del deploy.\n");
    exit(1);
}
$cname = "$dist/CNAME";
if (str_ends_with(strtolower($host), '.github.io')) {
    if (is_file($cname) && !unlink($cname)) {
        exit(1);
    }
} elseif (file_put_contents($cname, $host . "\n") === false) {
    exit(1);
}
