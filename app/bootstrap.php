<?php

declare(strict_types=1);

require_once __DIR__ . '/assets.php';
require_once __DIR__ . '/sections.php';
require_once __DIR__ . '/blog.php';
require_once __DIR__ . '/projects.php';
require_once __DIR__ . '/seo.php';
require_once __DIR__ . '/services.php';
require_once __DIR__ . '/site.php';

function siteConfig(): array
{
    $envPath = dirname(__DIR__) . '/.env';
    $source = is_file($envPath) ? file_get_contents($envPath) : '';
    $env = $source === false ? false : parse_ini_string(
        preg_replace('/^\h*#.*$/m', '', $source),
        false,
        INI_SCANNER_RAW,
    );
    if ($env === false) {
        throw new RuntimeException('Could not read .env.');
    }

    $perPage = filter_var($env['BLOG_PER_PAGE'] ?? '10', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);
    $tocIncludesH3 = filter_var(
        $env['BLOG_TOC_INCLUDE_H3'] ?? 'false',
        FILTER_VALIDATE_BOOL,
        FILTER_NULL_ON_FAILURE,
    );
    $email = trim($env['CONTACT_EMAIL'] ?? '');
    $url = rtrim(trim($env['SITE_URL'] ?? ''), '/');

    if ($perPage === false || $tocIncludesH3 === null) {
        throw new RuntimeException('Invalid blog configuration in .env.');
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException('Invalid CONTACT_EMAIL in .env.');
    }
    if ($url !== '' && (
        !filter_var($url, FILTER_VALIDATE_URL)
        || !preg_match('~^https?://[^/?#]+(?:/[^?#]*)?$~iD', $url)
    )) {
        throw new RuntimeException('Invalid SITE_URL in .env.');
    }

    $youtube = trim($env['YOUTUBE_URL'] ?? '');
    if ($youtube !== '' && (!filter_var($youtube, FILTER_VALIDATE_URL) || !preg_match('~^https?://~i', $youtube))) {
        throw new RuntimeException('Invalid YOUTUBE_URL in .env.');
    }

    return [
        'name' => trim($env['SITE_NAME'] ?? '') ?: 'Pablo Servizi Web',
        'url' => $url,
        'email' => $email,
        'youtube' => $youtube,
        'home' => [
            'intro' => trim($env['HOME_INTRO'] ?? 'Aiuto professionisti e piccole imprese a semplificare il lavoro quotidiano attraverso applicazioni web, siti vetrina e integrazioni AI.'),
        ],
        'perPage' => $perPage,
        'tocIncludesH3' => $tocIncludesH3,
    ];
}
