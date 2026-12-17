<?php

declare(strict_types=1);

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function siteEntries(): array
{
    return [...blogArticles(), ...sectionEntries('strumenti'), ...sectionEntries('soluzioni')];
}

function siteMenus(bool $hasTools): array
{
    return [
        'main' => [
            '/servizi/' => 'Servizi',
            '/chi-sono/' => 'Chi sono',
            sectionPath('blog') => SECTIONS['blog']['title'],
            sectionPath('progetti') => SECTIONS['progetti']['title'],
            ...($hasTools ? [sectionPath('strumenti') => SECTIONS['strumenti']['title']] : []),
        ],
        'technical' => [
            sectionPath('blog-tecnico') => SECTIONS['blog-tecnico']['title'],
            '/progetti-tecnici/' => 'Progetti tecnici',
        ],
    ];
}

function sitePages(array $config, ?array $entries = null): array
{
    $pages = [
        '/' => [
            'view' => 'home',
            'title' => $config['name'],
            'lastModified' => '2026-12-17',
        ],
        '/chi-sono/' => [
            'view' => 'about',
            'noindex' => true,
            'seoTitle' => 'Sviluppatore web freelance a Milano',
            'title' => 'Chi sono',
            'description' => 'Sviluppatore web freelance con base a Milano. Sviluppo software dal 2008 e realizzo applicazioni web per professionisti e piccole imprese.',
            'lastModified' => '2026-12-13',
        ],
        '/servizi/' => [
            'view' => 'services',
            'title' => 'Servizi',
            'seoTitle' => 'Sviluppo web, siti vetrina e formazione AI',
            'description' => 'Applicazioni web da 499 €, siti vetrina da 299 €, formazione e integrazione AI su preventivo. Prima call gratuita di 30 minuti.',
            'lastModified' => '2026-12-13',
        ],
    ];

    foreach (SERVICES as $slug => $service) {
        $pages[servicePath($slug)] = [
            'view' => 'service', 'service' => $slug,
            'title' => $service['title'], 'description' => $service['description'],
            'seoTitle' => $service['seoTitle'], 'lastModified' => $service['lastModified'] ?? '2026-12-13',
        ];
    }
    $pages['/progetti-tecnici/'] = [
        'view' => 'technical-projects',
        'title' => 'Progetti tecnici',
        'description' => 'Strumenti per lo sviluppo in locale, le immagini e il lavoro nel browser.',
        'items' => require __DIR__ . '/technical-projects.php',
    ];
    foreach (['zampgui', 'pixogui', 'dev-utilities'] as $slug) {
        $pages["/progetti-tecnici/$slug/"] = [
            'view' => 'redirect',
            'noindex' => true,
            'target' => "/progetti-tecnici/#$slug",
        ];
    }
    $entries ??= siteEntries();
    $pages += sectionPages($entries, $config['perPage']);
    $highlights = [];
    foreach ($entries as $entry) {
        $source = entryPath($entry);
        if (($entry['category'] ?? null) === 'article') {
            $highlights['blog'][] = $entry;
        } elseif (!empty($entry['home_order'])) {
            if (($entry['category'] ?? null) === 'project') {
                $highlights['progetti'][] = $entry;
            } elseif ($entry['section'] === 'strumenti') {
                $highlights['strumenti'][] = $entry;
            }
        }
        $targets = $entry['related'] ?? [];
        if (!empty($entry['service'])) {
            $targets[] = servicePath($entry['service']);
        }
        foreach ($targets as $target) {
            if (isset($config['draftPaths'][$target])) {
                continue;
            }
            if (!isset($pages[$target])) {
                throw new RuntimeException("Collegamento mancante da $source a $target");
            }
            $pages[$source]['related'][$target] = $pages[$target]['title'];
            $pages[$target]['related'][$source] = $entry['title'];
        }
    }
    foreach (['progetti', 'strumenti', 'blog'] as $section) {
        if (empty($highlights[$section])) {
            continue;
        }
        usort($highlights[$section], static fn($a, $b) =>
            ($section === 'blog' ? 0 : $a['home_order'] <=> $b['home_order'])
            ?: strcmp($b['date'], $a['date']) ?: strcmp($b['id'], $a['id']));
        $pages['/']['highlights'][$section] = array_slice($highlights[$section], 0, 3);
    }
    foreach ($pages as &$page) {
        $page['hasTools'] = isset($pages['/strumenti/']);
    }
    unset($page);
    return $pages;
}

function notFoundPage(bool $hasTools = false): array
{
    return ['view' => 'not-found', 'title' => 'Pagina non trovata', 'hasTools' => $hasTools];
}

function renderPage(string $path, array $page, array $config): string
{
    // Relative links also work when GitHub Pages serves the site under a repository path.
    $depth = substr_count($path, '/') - 1;
    $base = $page['view'] === 'not-found' ? rtrim(parse_url($config['url'], PHP_URL_PATH) ?? '', '/') . '/' : str_repeat('../', $depth);
    $link = static fn(string $target): string => escape(($base . ltrim($target, '/')) ?: './');
    if ($page['view'] === 'redirect') {
        $to = $link($page['target']);
        return '<!doctype html><html lang="it"><meta charset="utf-8"><title>Progetti tecnici</title>'
            . '<meta name="robots" content="noindex"><meta http-equiv="refresh" content="0;url=' . $to . '">'
            . '<a href="' . $to . '">Vai al progetto</a></html>';
    }
    $assetLink = static fn(string $file): string => $link(assetPath($file));
    $menus = siteMenus($page['hasTools']);
    $seo = pageSeo($path, $page, $config);
    $entry = $page['entry'] ?? null;
    $markup = $page['view'] === 'article'
        ? articleMarkup($entry['file'], static fn(string $file): string => $assetLink(contentAsset($entry, $file)))
        : null;
    $hasStickyToc = ($entry['sticky_toc'] ?? false) && ($markup['outline'] ?? []) !== [];
    $year = (new DateTimeImmutable('now', new DateTimeZone('Europe/Rome')))->format('Y');

    ob_start();
    try {
        require __DIR__ . '/views/layout.php';
        return ob_get_contents();
    } finally {
        ob_end_clean();
    }
}
