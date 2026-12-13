<?php

declare(strict_types=1);

function checkMetadata(array &$entry): void
{
    $path = entryPath($entry);
    foreach (['date', 'updated'] as $key) {
        if ($key === 'updated' && !array_key_exists($key, $entry)) {
            continue;
        }
        $date = $entry[$key] ?? '';
        if (!is_string($date) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $date, $parts)
            || !checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])) {
            throw new RuntimeException("Data mancante o non valida ($key) in $path");
        }
    }
    foreach (['title', 'description'] as $key) {
        if (trim($entry[$key] ?? '') === '') {
            fwrite(STDERR, "WARNING: $key mancante in $path\n");
            $entry[$key] = $key === 'title' ? str_replace('-', ' ', $entry['slug']) : '';
        }
        if (isset($entry['seo'][$key]) && trim($entry['seo'][$key]) === '') {
            fwrite(STDERR, "WARNING: seo.$key vuoto in $path\n");
            unset($entry['seo'][$key]);
        }
    }
}

function internalTarget(string $url, string $source, string $base): ?array
{
    $parts = parse_url(trim($url));
    if ($parts === false) {
        throw new RuntimeException("URL non valido in $source: $url");
    }
    $prefix = parse_url($base, PHP_URL_PATH) ?? '';
    $path = rawurldecode($parts['path'] ?? '');
    if (isset($parts['host'])) {
        if (strcasecmp($parts['host'], parse_url($base, PHP_URL_HOST) ?? '') !== 0) {
            return null;
        }
    } elseif (isset($parts['scheme'])) {
        return null;
    }
    if (str_starts_with($path, '/')) {
        if ($prefix !== '' && !str_starts_with($path, $prefix . '/')) {
            return null;
        }
        $path = substr($path, strlen($prefix));
    } elseif ($path === '') {
        $path = $source;
    } else {
        $path = (str_ends_with($source, '/') ? $source : dirname($source) . '/') . $path;
    }
    $segments = [];
    foreach (explode('/', $path) as $segment) {
        if ($segment === '..') {
            array_pop($segments);
        } elseif ($segment !== '' && $segment !== '.') {
            $segments[] = $segment;
        }
    }
    return ['/' . implode('/', $segments), rawurldecode($parts['fragment'] ?? '')];
}

function validateExport(string $root, array $pages, string $base): void
{
    // Match filenames exactly, including case, even when building on Windows.
    $files = [];
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)) as $file) {
        $files[str_replace('\\', '/', substr($file->getPathname(), strlen($root)))] = true;
    }
    $anchors = $links = [];
    foreach ([...array_keys($pages), '/404.html'] as $path) {
        $file = $path === '/404.html' ? $path : $path . 'index.html';
        $doc = Dom\HTMLDocument::createFromFile($root . $file, LIBXML_NOERROR, 'UTF-8');
        foreach ($doc->querySelectorAll('[id]') as $node) {
            $anchors[$file][$node->id] = true;
        }
        foreach ($doc->querySelectorAll('[href], [src], [srcset], [poster], meta[property="og:image"]') as $node) {
            if ($node->hasAttribute('srcset')) {
                foreach (preg_split('/,\s+(?!base64)/', $node->getAttribute('srcset')) as $candidate) {
                    $links[$path][] = preg_split('/\s+/', trim($candidate))[0];
                }
            }
            foreach (['href', 'src', 'poster', 'content'] as $key) {
                if ($node->hasAttribute($key)) {
                    $links[$path][] = $node->getAttribute($key);
                }
            }
        }
    }
    foreach (array_keys($files) as $file) {
        if (str_ends_with($file, '.css')) {
            $css = preg_replace('~/\*.*?\*/~s', '', file_get_contents($root . $file));
            preg_match_all('~url\(\s*["\']?([^)"\']+)["\']?\s*\)~i', $css, $matches);
            foreach ($matches[1] as $url) {
                if (!str_starts_with($url, '#')) {
                    $links[$file][] = trim($url);
                }
            }
        }
    }
    foreach ($links as $source => $urls) {
        foreach (array_unique($urls) as $url) {
            $target = internalTarget($url, $source, $base);
            if ($target === null) {
                continue;
            }
            [$file, $anchor] = $target;
            if (!isset($files[$file])) {
                $file = rtrim($file, '/') . '/index.html';
            }
            if (!isset($files[$file]) || ($anchor !== '' && str_ends_with($file, '.html') && !isset($anchors[$file][$anchor]))) {
                throw new RuntimeException("Link o risorsa mancante in $source: $url");
            }
        }
    }
}
