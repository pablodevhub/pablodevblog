<?php

declare(strict_types=1);

function blogArticles(): array
{
    // Add each article here. Its slug is also the filename and public URL.
    $catalog = [
        'pubblicare-sito-cloudflare-pages' => [
            'title' => 'Pubblicare un sito statico su Cloudflare Pages',
            'description' => 'Crea un progetto Pages con Direct Upload, pubblica i file statici e collega un sottodominio.',
            'date' => '2026-12-06',
            'featuredImage' => [
                'file' => 'cover-cloudflare-pages.webp',
                'alt' => '',
            ],
        ],
        'pubblicare-sito-github-pages' => [
            'title' => 'Pubblicare un sito statico su GitHub Pages',
            'description' => 'Configura il branch di pubblicazione, verifica il deploy e collega un sottodominio con un record CNAME.',
            'date' => '2026-12-06',
            'featuredImage' => [
                'file' => 'cover-github-pages.webp',
                'alt' => '',
            ],
        ],
        'layout-php-riutilizzabile' => [
            'title' => 'Un layout riutilizzabile in PHP',
            'description' => 'Un esempio pratico per condividere header e footer tra più pagine con un solo template.',
            'date' => '2026-12-05',
        ],
    ];

    $articles = [];
    foreach ($catalog as $slug => $article) {
        if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $slug)) {
            throw new RuntimeException("Invalid article slug: $slug");
        }
        $file = dirname(__DIR__) . "/content/articoli/$slug.php";
        if (!is_file($file)) {
            throw new RuntimeException("Missing article: $file");
        }
        $article['featuredImage'] ??= ['file' => 'cover-default.webp', 'alt' => ''];
        $imageFile = $article['featuredImage']['file'];
        $imagePath = dirname(__DIR__) . '/public/assets/' . $imageFile;
        if (!preg_match('/^[a-zA-Z0-9._-]+\.(?:avif|gif|ico|jpe?g|png|svg|webp)$/D', $imageFile)
            || !is_file($imagePath) || is_link($imagePath)
        ) {
            throw new RuntimeException("Invalid featured image for $slug: $imageFile");
        }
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

    return ['outline' => $outline, 'html' => $html];
}
