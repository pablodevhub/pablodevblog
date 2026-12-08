<?php

declare(strict_types=1);

function pageSeo(string $path, array $page, array $config): array
{
    $author = $config['author'];
    // Edit search titles and descriptions here. The catalog supplies defaults for new articles.
    $pages = [
        'home' => [
            'title' => "$author | Sviluppo web e integrazione AI a Milano",
            'description' => "$author, sviluppatore freelance a Milano. Siti vetrina, web app su misura, integrazione e formazione AI per imprenditori e professionisti.",
        ],
        'blog' => [
            'title' => "Blog di programmazione | $author",
            'description' => "Guide pratiche di $author su PHP, sviluppo web e pubblicazione di siti statici su GitHub Pages e Cloudflare Pages.",
        ],
        'projects' => [
            'title' => "Progetti di sviluppo software | $author",
            'description' => 'ZampGUI, PixoGUI e Dev Utilities. Tre progetti per sviluppare in locale, convertire immagini e usare strumenti web nel browser.',
        ],
    ];
    $articles = [
        'layout-php-riutilizzabile' => [
            'title' => 'Layout riutilizzabile in PHP con header e footer condivisi',
            'description' => 'Come usare un template PHP comune per condividere header e footer, organizzare i contenuti e riusare lo stesso layout nella build statica.',
        ],
        'pubblicare-sito-github-pages' => [
            'title' => 'Come pubblicare un sito statico su GitHub Pages',
            'description' => 'Guida pratica per pubblicare un sito statico su GitHub Pages dal branch gh-pages, verificare il deploy e collegare un sottodominio con un CNAME.',
        ],
        'pubblicare-sito-cloudflare-pages' => [
            'title' => 'Come pubblicare un sito statico su Cloudflare Pages con Wrangler',
            'description' => 'Crea un progetto Cloudflare Pages e pubblica il sito statico con Wrangler. Verifica il deploy di produzione e collega un sottodominio via CNAME.',
        ],
    ];

    $article = $page['article'] ?? null;
    $notFound = $page['view'] === 'not-found';
    $canonical = $notFound ? null : publicUrl($config['url'], $path);
    $details = $article === null ? ($pages[$page['view']] ?? []) : ($articles[$article['slug']] ?? []);
    $details += [
        'title' => $page['title'] . ' | ' . $config['name'],
        'description' => $page['description'] ?? '',
    ];
    if ($page['view'] === 'blog' && $page['number'] > 1) {
        $number = $page['number'];
        $details['title'] .= " · Pagina $number";
        $details['description'] = "Pagina $number del blog di programmazione di $author. " . $details['description'];
    }

    $openGraph = [];
    if ($canonical !== null) {
        $image = $article['featuredImage']['file'] ?? ($page['view'] === 'home' ? 'profilo.webp' : 'cover-default.webp');
        $openGraph = [
            'og:type' => $article === null ? 'website' : 'article',
            'og:locale' => 'it_IT',
            'og:site_name' => $config['name'],
            'og:title' => $details['title'],
            'og:description' => $details['description'],
            'og:url' => $canonical,
            'og:image' => publicUrl($config['url'], '/assets/' . $image),
        ];
        if ($article !== null) {
            $date = new DateTimeImmutable($article['date'], new DateTimeZone('Europe/Rome'));
            $openGraph['article:published_time'] = $date->format(DATE_ATOM);
        }
    }

    return $details + [
        'canonical' => $canonical,
        'noindex' => $notFound,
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
