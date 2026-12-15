<?php

declare(strict_types=1);

const SECTIONS = [
    'blog' => [
        'title' => 'Blog',
        'seoTitle' => 'Siti web, applicazioni e AI per professionisti e imprese',
        'type' => 'blog',
        'description' => 'Articoli per professionisti e imprenditori su siti web, strumenti su misura e uso pratico dell’intelligenza artificiale.',
    ],
    'progetti' => [
        'title' => 'Progetti',
        'seoTitle' => 'Esempi di applicazioni web, siti e automazioni AI',
        'type' => 'projects',
        'description' => 'Siti web, applicazioni dimostrative e integrazioni AI pensati per risolvere problemi concreti.',
    ],
    'blog-tecnico' => [
        'title' => 'Blog tecnico',
        'type' => 'blog',
        'description' => 'Guide pratiche su PHP, Linux, sviluppo web e pubblicazione di siti statici.',
    ],
    'progetti-tecnici' => [
        'title' => 'Progetti tecnici',
        'type' => 'projects',
        'description' => 'ZampGUI, PixoGUI e Dev Utilities. Strumenti per lo sviluppo in locale, le immagini e il lavoro nel browser.',
    ],
    'strumenti' => [
        'title' => 'Strumenti gratuiti',
        'type' => 'tools',
        'description' => 'Strumenti gratuiti da usare nel browser per organizzare il lavoro di ogni giorno.',
    ],
    'soluzioni' => [
        'title' => 'Pagina commerciale specifica',
        'type' => 'solution',
    ],
];

function sectionEntries(string $section): array
{
    if (!isset(SECTIONS[$section])) {
        throw new RuntimeException("Unknown section: $section.");
    }

    $directory = dirname(__DIR__) . "/content/$section";
    $catalog = require "$directory/_catalog.php";
    $entries = [];
    $usedIds = [];
    foreach ($catalog as $key => $entry) {
        $slug = (string) $key;
        if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $slug)) {
            throw new RuntimeException("Invalid slug in $section: $slug.");
        }
        $id = $entry['id'] ?? '';
        if (!is_string($id) || !preg_match('/^(?!00000$)[0-9]{5}$/D', $id)) {
            throw new RuntimeException("Invalid ID for $section/$slug. Use a five-digit string from 00001 to 99999.");
        }
        if (isset($usedIds[$id])) {
            throw new RuntimeException("Duplicate ID $id in $section: {$usedIds[$id]} and $slug.");
        }
        $usedIds[$id] = $slug;
        if (array_key_exists('public_visible', $entry) && !is_bool($entry['public_visible'])) {
            throw new RuntimeException("public_visible must be a boolean for $section/$slug.");
        }

        $file = "$directory/$id-$slug.php";
        if (!is_file($file)) {
            throw new RuntimeException("Missing content file: $file");
        }
        $entry['title'] ??= '';
        if (isset($entry['home_order']) && (!is_int($entry['home_order']) || $entry['home_order'] < 1)) {
            throw new RuntimeException("home_order deve essere un intero positivo in $section/$slug.");
        }
        if ($section === 'soluzioni' && isset(SERVICES[$slug])) {
            throw new RuntimeException("Slug già usato da un servizio: $slug");
        }
        if (in_array($section, ['soluzioni', 'strumenti'], true) && !isset(SERVICES[$entry['service'] ?? ''])) {
            throw new RuntimeException("Servizio principale mancante o non valido per $section/$slug.");
        }
        if (SECTIONS[$section]['type'] !== 'projects') {
            $entry['description'] ??= '';
        }
        $entries[] = ['slug' => $slug, 'section' => $section, 'file' => $file] + $entry;
    }
    return $entries;
}

function sectionPath(string $section, int $number = 1): string
{
    return $number === 1 ? "/$section/" : "/$section/pagina/$number/";
}

function entryPath(array $entry): string
{
    if ($entry['section'] === 'soluzioni') {
        return servicePath($entry['slug']);
    }
    return sectionPath($entry['section']) . $entry['slug'] . '/';
}

function paginationNumbers(int $number, int $lastPage): array
{
    return array_values(array_unique([
        1,
        ...range(max(1, $number - 3), min($lastPage, $number + 3)),
        $lastPage,
    ]));
}

function sectionPages(array $entries, int $perPage): array
{
    $bySection = [];
    foreach ($entries as $entry) {
        $section = $entry['section'];
        if (!isset(SECTIONS[$section]) || !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $entry['slug'])) {
            throw new RuntimeException("Invalid section or slug for {$entry['slug']}.");
        }
        $bySection[$section][] = $entry;
    }

    $pages = [];
    foreach (SECTIONS as $section => $definition) {
        $entries = $bySection[$section] ?? [];
        usort($entries, static fn(array $a, array $b): int =>
            strcmp($b['date'], $a['date']) ?: strcmp($b['id'], $a['id']));
        $chunks = $section === 'soluzioni' ? [] : (array_chunk($entries, $perPage) ?: [[]]);
        if ($section === 'strumenti' && !$entries) {
            continue;
        }
        foreach ($chunks as $index => $items) {
            $number = $index + 1;
            $pages[sectionPath($section, $number)] = [
                'view' => 'listing',
                'seoTitle' => $number === 1 ? ($definition['seoTitle'] ?? $definition['title']) : null,
                'section' => $section,
                'type' => $definition['type'],
                'title' => $definition['title'] . ($number === 1 ? '' : " · Pagina $number"),
                'description' => $definition['description'],
                'items' => $items,
                'number' => $number,
                'lastPage' => count($chunks),
            ];
        }
        foreach ($entries as $entry) {
            $path = entryPath($entry);
            if (isset($pages[$path])) {
                throw new RuntimeException("Duplicate content route: $path.");
            }
            $pages[$path] = [
                'view' => match ($definition['type']) {
                    'blog' => 'article',
                    'projects' => 'project',
                    'tools' => 'tool',
                    'solution' => 'solution',
                },
                'section' => $section,
                'title' => $entry['title'],
                'description' => $entry['description'],
                'lastModified' => $entry['updated'] ?? $entry['date'],
                'entry' => $entry,
            ];
        }
    }
    return $pages;
}
