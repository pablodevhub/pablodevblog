<?php

declare(strict_types=1);

function draftBody(string $section): string
{
    if (SECTIONS[$section]['type'] === 'blog') {
        return "<p>Introduzione dell’articolo.</p>\n\n<h2>Prima sezione</h2>\n<p>Testo della sezione.</p>\n";
    }
    $fields = $section === 'progetti' ? <<<'PHP'
    'problem' => 'Descrivi il problema iniziale.',
    'solution' => 'Spiega come lo hai risolto.',
    'features' => ['Prima funzionalità', 'Seconda funzionalità'],
    // 'screenshots' => ['schermata.webp' => 'Descrizione della schermata'],
    // 'video' => 'https://www.youtube.com/watch?v=ID_VIDEO',
PHP
    : "    'details' => ['Descrizione del funzionamento.'],";
    return <<<PHP
<?php

return [
    'description' => 'Breve descrizione del progetto.',
$fields
    // 'url' => 'https://example.com/',
    // 'linkLabel' => 'Apri il progetto',
];

PHP;
}

function createDraft(string $section, string $title): void
{
    $root = dirname(__DIR__);
    $lock = fopen("$root/.build.lock", 'c');
    if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
        throw new RuntimeException('Altra operazione in corso.');
    }
    $lower = strtr(mb_strtolower($title, 'UTF-8'), [
        'à' => 'a', 'è' => 'e', 'é' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u',
    ]);
    $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $lower);
    $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($ascii)), '-');
    if ($slug === '') {
        throw new RuntimeException('Inserisci un titolo con lettere o numeri.');
    }
    $dir = "$root/content/$section";
    $catalog = "$dir/_catalog.php";
    $entries = sectionEntries($section);
    if (in_array($slug, array_column($entries, 'slug'), true)) {
        throw new RuntimeException("Slug già presente: $slug");
    }
    $next = 1 + max([0, ...array_column($entries, 'id')]);
    if ($next > 99999) {
        throw new RuntimeException('ID esauriti.');
    }
    $id = sprintf('%05d', $next);
    $file = "$dir/$id-$slug.php";
    $assets = assetFile("$section/$id");
    if (file_exists($assets) || glob("$dir/$id-*.php")) {
        throw new RuntimeException("ID già utilizzato: $id");
    }
    $date = (new DateTimeImmutable('now', new DateTimeZone('Europe/Rome')))->format('Y-m-d');
    $record = "    '$slug' => [\n        'id' => '$id',\n        'title' => " . var_export($title, true) . ",\n";
    $record .= "        'date' => '$date',\n        'public_visible' => false,\n";
    $record .= SECTIONS[$section]['type'] === 'blog'
        ? "        'description' => 'Breve descrizione dell’articolo.',\n"
        : "        'media' => 'tools',\n";
    $record .= "        // 'service' => 'applicazioni-web-su-misura',\n        'related' => [],\n    ],\n";
    $original = file_get_contents($catalog);
    $updated = preg_replace_callback('/\breturn\s*\[\s*\R/', static fn($match) => $match[0] . $record, $original, 1, $count);
    if ($count !== 1) {
        throw new RuntimeException("Controlla il formato del catalogo $catalog");
    }
    $temp = $catalog . '.' . bin2hex(random_bytes(6)) . '.tmp';
    $body = draftBody($section);
    try {
        if (file_put_contents($temp, $updated) !== strlen($updated)
            || !mkdir($assets) || !touch("$assets/.gitkeep")
            || file_put_contents($file, $body) !== strlen($body)
            || file_get_contents($catalog) !== $original || !rename($temp, $catalog)) {
            throw new RuntimeException('Impossibile salvare la bozza.');
        }
    } catch (Throwable $e) {
        foreach ([$temp, $file, "$assets/.gitkeep"] as $created) {
            if (is_file($created)) {
                unlink($created);
            }
        }
        if (is_dir($assets)) {
            rmdir($assets);
        }
        throw $e;
    }
    fclose($lock);
    echo "Bozza locale creata.\n$file\n$catalog\n$assets\nAnteprima: /$section/$slug/\n";
}
