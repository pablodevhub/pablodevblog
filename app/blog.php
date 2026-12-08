<?php

declare(strict_types=1);

function blogArticles(): array
{
    // The slug sets the URL. The five-digit ID sets the article's asset directory.
    $catalog = [
        'ambiente-lamp-docker-linux-php-mariadb-backup' => [
            'id' => '00006',
            'title' => 'Ambiente LAMP locale con Docker su Linux: PHP, MariaDB, phpMyAdmin e backup con script',
            'description' => 'Guida pratica per costruire un ambiente di sviluppo LAMP con Docker su Linux: Apache e PHP con errori sempre visibili, MariaDB, phpMyAdmin, Composer, Sass, Node con nvm, log sull’host, backup e restore.',
            'date' => '2026-12-08',
            'featuredImage' => [
                'file' => 'cover.webp',
                'alt' => 'Illustrazione minimale di tre blocchi collegati tra loro: un server web, un database e una finestra del browser',
            ],
        ],
        'nautilus-converti-immagini-webp-tasto-destro' => [
            'id' => "00005",
            'title' => 'Convertire immagini in WebP dal tasto destro di Files (Nautilus)',
            'description' => 'Uno script Nautilus con cwebp per convertire in WebP le immagini selezionate, su AlmaLinux, Debian 13 e Ubuntu.',
            'date' => '2026-12-07',
            'featuredImage' => [
                'file' => 'cover.webp',
                'alt' => '',
            ],
        ],
        'nautilus-menu-tasto-destro-sfondo-cartella-playlist-vlc' => [
            'id' => "00004",
            'title' => 'Aggiungere una voce al tasto destro sullo sfondo di una cartella in Files (Nautilus): esempio con playlist VLC',
            'description' => 'Gli script di Nautilus compaiono solo con una selezione. Come usare nautilus-python e get_background_items per un menu sul tasto destro nello spazio vuoto di una cartella, su AlmaLinux, Debian 13 e Ubuntu.',
            'date' => '2026-12-07',
            'featuredImage' => [
                'file' => 'cover.webp',
                'alt' => '',
            ],
        ],
        'pubblicare-sito-cloudflare-pages' => [
            'id' => "00003",
            'title' => 'Pubblicare un sito statico su Cloudflare Pages',
            'description' => 'Crea un progetto Pages con Direct Upload, pubblica i file statici e collega un sottodominio.',
            'date' => '2026-12-06',
            'featuredImage' => [
                'file' => 'cover-cloudflare-pages.webp',
                'alt' => '',
            ],
        ],
        'pubblicare-sito-github-pages' => [
            'id' => "00002",
            'title' => 'Pubblicare un sito statico su GitHub Pages',
            'description' => 'Configura il branch di pubblicazione, verifica il deploy e collega un sottodominio con un record CNAME.',
            'date' => '2026-12-06',
            'featuredImage' => [
                'file' => 'cover-github-pages.webp',
                'alt' => '',
            ],
        ],
        'layout-php-riutilizzabile' => [
            'id' => "00001",
            'title' => 'Un layout riutilizzabile in PHP',
            'description' => 'Un esempio pratico per condividere header e footer tra più pagine con un solo template.',
            'date' => '2026-12-05',
            'updated' => '2026-12-08',
            'public_visible' => false,
        ],
    ];

    $articles = [];
    $usedIds = [];
    foreach ($catalog as $slug => $article) {
        if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $slug)) {
            throw new RuntimeException("Invalid article slug: $slug");
        }
        $id = $article['id'] ?? '';
        if (!is_string($id) || !preg_match('/^(?!00000$)[0-9]{5}$/D', $id) || isset($usedIds[$id])) {
            throw new RuntimeException("Invalid or duplicate article ID for $slug.");
        }
        $usedIds[$id] = true;
        if (array_key_exists('public_visible', $article) && !is_bool($article['public_visible'])) {
            throw new RuntimeException("public_visible must be a boolean for $slug.");
        }
        $file = dirname(__DIR__) . "/content/articoli/$slug.php";
        if (!is_file($file)) {
            throw new RuntimeException("Missing article: $file");
        }
        $hasCustomCover = isset($article['featuredImage']);
        $article['featuredImage'] ??= ['file' => 'cover-default.webp', 'alt' => ''];
        $imageFile = $article['featuredImage']['file'];
        $imageAsset = $hasCustomCover ? "$id/$imageFile" : $imageFile;
        $imagePath = dirname(__DIR__) . '/public/assets/' . $imageAsset;
        if (!preg_match('/^[a-zA-Z0-9._-]+\.(?:avif|gif|ico|jpe?g|png|svg|webp)$/D', $imageFile)
            || !is_file($imagePath) || is_link($imagePath) || is_link(dirname($imagePath))
        ) {
            throw new RuntimeException("Invalid featured image for $slug: $imageAsset");
        }
        $article['featuredImage']['file'] = $imageAsset;
        $articles[] = ['slug' => $slug, 'file' => $file] + $article;
    }

    usort($articles, static fn(array $first, array $second): int =>
        strcmp($second['date'], $first['date']) ?: strcmp($first['slug'], $second['slug'])
    );
    return $articles;
}

function blogPath(int $number = 1): string
{
    return $number === 1 ? '/blog/' : "/blog/pagina/$number/";
}

function articlePath(string $slug): string
{
    return "/blog/$slug/";
}

function paginationNumbers(int $number, int $lastPage): array
{
    return array_values(array_unique([
        1,
        ...range(max(1, $number - 2), min($lastPage, $number + 2)),
        $lastPage,
    ]));
}

function displayDate(string $date): string
{
    return (new DateTimeImmutable($date))->format('d/m/Y');
}

function articleMarkup(string $file, array $config): array
{
    ob_start();
    try {
        require $file;
        $fragment = ob_get_contents();
    } finally {
        ob_end_clean();
    }

    $document = Dom\HTMLDocument::createFromString(
        '<!doctype html><html><body>' . $fragment . '</body></html>',
        LIBXML_NOERROR,
        'UTF-8',
    );
    $body = $document->body;
    $usedIds = ['main-content' => true, 'article-toc' => true];
    foreach ($body->querySelectorAll('[id]:not(h2, h3)') as $element) {
        $usedIds[$element->id] = true;
    }

    // Reserve authored heading IDs before generating anchors, so existing links stay valid.
    $headings = iterator_to_array($body->querySelectorAll('h2, h3'));
    $authoredIds = [];
    foreach ($headings as $index => $heading) {
        if ($heading->id !== '' && !isset($usedIds[$heading->id])) {
            $authoredIds[$index] = $heading->id;
            $usedIds[$heading->id] = true;
        }
    }

    $outline = [];
    foreach ($headings as $index => $heading) {
        $text = trim($heading->textContent);
        $id = $authoredIds[$index] ?? '';
        if ($id === '') {
            $slug = trim(preg_replace('/[^\p{L}\p{N}]+/u', '-', mb_strtolower($text, 'UTF-8')), '-');
            $baseId = $slug !== '' ? $slug : 'sezione';
            $id = $baseId;
            for ($suffix = 2; isset($usedIds[$id]); $suffix++) {
                $id = "$baseId-$suffix";
            }
            $usedIds[$id] = true;
        }
        $heading->id = $id;

        $level = $heading->localName === 'h2' ? 2 : 3;
        if ($text !== '' && ($level === 2 || $config['tocIncludesH3'])) {
            $outline[] = ['level' => $level, 'text' => $text, 'id' => $id];
        }
    }

    foreach ($body->querySelectorAll('table') as $table) {
        $container = $document->createElement('div');
        $container->className = 'table-scroll';
        $container->setAttribute('tabindex', '0');
        $container->setAttribute('role', 'group');
        $caption = $table->querySelector('caption');
        $container->setAttribute('aria-label', trim($caption?->textContent ?? '') ?: 'Tabella');
        $table->before($container);
        $container->append($table);
    }

    $html = '';
    foreach ($body->childNodes as $child) {
        $html .= $document->saveHtml($child);
    }

    return [
        'outline' => $outline,
        'html' => $html,
        'hasImageViewer' => $body->querySelector('.article-image a[href] img, .article-gallery a[href] img') !== null,
    ];
}
