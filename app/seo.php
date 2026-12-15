<?php

declare(strict_types=1);

function pageSeo(string $path, array $page, array $config): array
{
    $siteName = $config['name'];
    // Entries can override their search title and description in their section catalog.
    $pages = [
        'home' => [
            'title' => "$siteName | Sviluppo web e integrazione AI a Milano",
            'description' => 'Sviluppo web freelance a Milano. Siti vetrina, web app su misura, integrazione e formazione AI per imprenditori e professionisti.',
        ],
    ];
    $entry = $page['entry'] ?? null;
    $article = $page['view'] === 'article' ? $entry : null;
    $notFound = $page['view'] === 'not-found';
    $canonical = $notFound ? null : publicUrl($config['url'], $path);
    $details = $entry['seo'] ?? $pages[$page['view']] ?? [];
    $details += [
        'title' => ($page['seoTitle'] ?? $page['title']) . ' | ' . $config['name'],
        'description' => $page['description'] ?? '',
    ];
    if ($page['view'] === 'listing' && $page['number'] > 1) {
        $details['description'] = $page['title'] . '. ' . $details['description'];
    }

    $openGraph = [];
    if ($canonical !== null) {
        $image = match (true) {
            $article !== null => $article['featuredImage']['file'],
            isset($entry['image']) => contentAsset($entry, $entry['image']),
            $page['view'] === 'home' => 'profilo.webp',
            default => 'cover-default.webp',
        };
        $openGraph = [
            'og:type' => $article === null ? 'website' : 'article',
            'og:locale' => 'it_IT',
            'og:site_name' => $config['name'],
            'og:title' => $details['title'],
            'og:description' => $details['description'],
            'og:url' => $canonical,
            'og:image' => publicUrl($config['url'], assetPath($image)),
        ];
        if ($article !== null) {
            $date = new DateTimeImmutable($article['date'], new DateTimeZone('Europe/Rome'));
            $openGraph['article:published_time'] = $date->format(DATE_ATOM);
        }
    }

    return $details + [
        'canonical' => $canonical,
        'noindex' => $notFound || ($page['noindex'] ?? false),
        'openGraph' => $openGraph,
    ];
}

function publicUrl(string $siteUrl, string $path): ?string
{
    return $siteUrl === '' ? null : $siteUrl . $path;
}

function robotsText(string $siteUrl): string
{
    $sitemap = publicUrl($siteUrl, '/sitemap.xml');
    return "User-agent: *\nAllow: /\n" . ($sitemap === null ? '' : "\nSitemap: $sitemap\n");
}

function sitemapXml(string $siteUrl, array $pages): string
{
    $xml = new XMLWriter();
    $xml->openMemory();
    $xml->setIndent(true);
    $xml->startDocument('1.0', 'UTF-8');
    $xml->startElement('urlset');
    $xml->writeAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
    foreach ($pages as $path => $page) {
        if ($page['noindex'] ?? false) {
            continue;
        }
        $xml->startElement('url');
        $xml->writeElement('loc', publicUrl($siteUrl, $path));
        if (isset($page['lastModified'])) {
            $date = $page['lastModified'];
            if (!is_string($date) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $date, $parts)
                || !checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])
            ) {
                throw new RuntimeException("Invalid sitemap modification date for $path. Use YYYY-MM-DD.");
            }
            $xml->writeElement('lastmod', $date);
        }
        $xml->endElement();
    }
    $xml->endDocument();

    return $xml->outputMemory();
}

function structuredData(array $page, array $config, array $seo): array
{
    if ($seo['noindex'] || !$seo['canonical']) {
        return [];
    }
    $base = $config['url'];
    $brand = ['@type' => 'Organization', 'name' => $config['name'], 'url' => $base . '/'];
    $item = match ($page['view']) {
        'home' => ['@type' => 'WebSite', 'name' => $config['name'], 'publisher' => $brand],
        'article' => [
            '@type' => 'BlogPosting', 'headline' => $page['title'], 'author' => $brand,
            'image' => $seo['openGraph']['og:image'], 'datePublished' => $page['entry']['date'],
            'dateModified' => $page['lastModified'],
        ],
        'service', 'solution' => ['@type' => 'Service', 'name' => $page['title'], 'provider' => $brand, 'areaServed' => 'Italia'],
        'tool' => ['@type' => 'WebApplication', 'name' => $page['title'], 'publisher' => $brand,
            'isAccessibleForFree' => true, 'operatingSystem' => 'Any', 'applicationCategory' => 'BusinessApplication'],
        default => ['@type' => 'WebPage', 'name' => $page['title']],
    };
    $graph = [$item + ['url' => $seo['canonical'], 'description' => $seo['description']]];
    if ($page['view'] !== 'home') {
        $trail = [$base . '/' => 'Home'];
        if (in_array($page['view'], ['service', 'solution'], true)) {
            $trail[$base . '/servizi/'] = 'Servizi';
            if ($page['view'] === 'solution') {
                $parent = $page['entry']['service'];
                $trail[$base . servicePath($parent)] = SERVICES[$parent]['title'];
            }
        } elseif (isset($page['section'])) {
            $trail[$base . sectionPath($page['section'])] = SECTIONS[$page['section']]['title'];
        }
        $trail[$seo['canonical']] = $page['title'];
        $crumbs = [];
        foreach ($trail as $url => $name) {
            $crumbs[] = ['@type' => 'ListItem', 'position' => count($crumbs) + 1, 'name' => $name, 'item' => $url];
        }
        $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => $crumbs];
    }
    return ['@context' => 'https://schema.org', '@graph' => $graph];
}
