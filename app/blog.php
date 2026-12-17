<?php

declare(strict_types=1);

function blogArticles(): array
{
    $articles = [];
    $dates = [];
    foreach (sectionEntries('blog') as $article) {
        if (!in_array($article['category'] ?? null, ['article', 'technical', 'project'], true)) {
            throw new RuntimeException("Categoria mancante o non valida per {$article['slug']}.");
        }
        if ($article['category'] === 'technical') {
            $article['section'] = 'blog-tecnico';
        }
        $dates[$article['id']] = $article['date'] ?? '';

        if (array_key_exists('sticky_toc', $article) && !is_bool($article['sticky_toc'])) {
            throw new RuntimeException("sticky_toc must be a boolean for {$article['slug']}.");
        }

        $hasCustomCover = isset($article['featuredImage']);
        $article['featuredImage'] ??= ['file' => 'cover-default.webp', 'alt' => ''];
        $imageFile = $article['featuredImage']['file'];
        $imageAsset = $hasCustomCover ? contentAsset($article, $imageFile) : $imageFile;
        $imagePath = assetFile($imageAsset);
        if (!preg_match('/^[a-zA-Z0-9._-]+\.(?:avif|gif|ico|jpe?g|png|svg|webp)$/D', $imageFile)
            || !is_file($imagePath) || is_link($imagePath) || is_link(dirname($imagePath))
        ) {
            throw new RuntimeException("Invalid featured image for {$article['slug']}: $imageAsset");
        }
        $article['featuredImage']['file'] = $imageAsset;
        $articles[] = $article;
    }

    ksort($dates, SORT_NUMERIC);
    $previous = '';
    foreach ($dates as $id => $date) {
        if ($date < $previous) {
            throw new RuntimeException("ID $id fuori ordine rispetto alla data di creazione.");
        }
        $previous = $date;
    }
    return $articles;
}

function displayDate(string $date): string
{
    return (new DateTimeImmutable($date))->format('d/m/Y');
}

function articleMarkup(string $file, Closure $asset): array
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
        if ($text !== '') {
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
