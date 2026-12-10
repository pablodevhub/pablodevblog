<?php

declare(strict_types=1);

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function sitePages(array $config, ?array $articles = null): array
{
    $pages = [
        '/' => [
            'view' => 'home',
            'title' => $config['name'],
            'lastModified' => '2026-12-06',
        ],
        '/chi-sono/' => [
            'view' => 'about',
            'title' => 'Chi sono',
            'description' => 'Sviluppatore web freelance con base a Milano. Sviluppo software dal 2008 e realizzo applicazioni web per professionisti e piccole imprese.',
            'lastModified' => '2026-12-10',
        ],
        '/servizi/' => [
            'view' => 'services',
            'title' => 'Servizi',
            'description' => 'Sviluppo di applicazioni web su misura a partire da 499 €. Prima call gratuita di 30 minuti per capire le esigenze e definire una proposta.',
            'lastModified' => '2026-12-10',
        ],
        '/progetti/' => [
            'view' => 'projects',
            'title' => 'Progetti',
            'lastModified' => '2026-12-06',
            'projects' => require __DIR__ . '/projects.php',
        ],
    ];

    $articles ??= blogArticles();
    $lastPage = max(1, (int) ceil(count($articles) / $config['perPage']));
    for ($number = 1; $number <= $lastPage; $number++) {
        $pages[blogPath($number)] = [
            'view' => 'blog',
            'title' => $number === 1 ? 'Blog' : "Blog · Pagina $number",
            'articles' => array_slice($articles, ($number - 1) * $config['perPage'], $config['perPage']),
            'number' => $number,
            'lastPage' => $lastPage,
        ];
    }

    foreach ($articles as $article) {
        $pages[articlePath($article['slug'])] = [
            'view' => 'article',
            'title' => $article['title'],
            'description' => $article['description'],
            'lastModified' => $article['updated'] ?? $article['date'],
            'article' => $article,
        ];
    }

    return $pages;
}

function notFoundPage(): array
{
    return ['view' => 'not-found', 'title' => 'Pagina non trovata'];
}

function renderPage(string $path, array $page, array $config): string
{
    // Relative links also work when GitHub Pages serves the site under a repository path.
    $depth = substr_count($path, '/') - 1;
    $base = $page['view'] === 'not-found' ? '/' : str_repeat('../', $depth);
    $link = static fn(string $target): string => escape(($base . ltrim($target, '/')) ?: './');
    $seo = pageSeo($path, $page, $config);
    $markup = $page['view'] === 'article' ? articleMarkup($page['article']['file']) : null;
    $hasStickyToc = ($page['article']['sticky_toc'] ?? false) && $markup['outline'] !== [];
    $year = (new DateTimeImmutable('now', new DateTimeZone('Europe/Rome')))->format('Y');

    ob_start();
    try {
        require __DIR__ . '/views/layout.php';
        return ob_get_contents();
    } finally {
        ob_end_clean();
    }
}
