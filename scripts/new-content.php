<?php

declare(strict_types=1);

require_once __DIR__ . '/workspace.php';

function draftBody(string $section): string
{
    if ($section === 'strumenti') {
        return <<<'HTML'
<section>
    <h2>Come usare lo strumento</h2>
    <p>Indica i dati da inserire e il risultato che si ottiene.</p>
    <!-- Aggiungi qui i controlli dello strumento. -->
</section>
<script src="<?= $asset('strumento.js') ?>" defer></script>
HTML;
    }
    if ($section === 'soluzioni') {
        return <<<'HTML'
<h2>Il problema da risolvere</h2>
<p>Descrivi una situazione concreta.</p>
<h2>Come posso aiutarti</h2>
<p>Spiega la soluzione, il risultato e i limiti.</p>
<h2>Da cosa dipende il costo</h2>
<p>Indica cosa occorre per preparare un preventivo.</p>
HTML;
    }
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

function createDraft(string $section, string $title, ?string $service = null): void
{
    $root = dirname(__DIR__);
    $lock = acquireBuildLock();
    if (in_array($section, ['strumenti', 'soluzioni'], true) && !isset(SERVICES[$service ?? ''])) {
        throw new RuntimeException('Seleziona un servizio principale.');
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
    if (in_array($slug, array_column($entries, 'slug'), true) || ($section === 'soluzioni' && isset(SERVICES[$slug]))) {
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
    $record .= SECTIONS[$section]['type'] === 'projects'
        ? "        'media' => 'tools',\n"
        : "        'description' => 'Breve descrizione del contenuto.',\n";
    if (in_array($section, ['progetti', 'strumenti'], true)) {
        $record .= "        // 'home_order' => 1,\n";
    }
    $record .= $service === null ? "        // 'service' => 'applicazioni-web-su-misura',\n"
        : "        'service' => " . var_export($service, true) . ",\n";
    $record .= "        'related' => [],\n    ],\n";
    $original = file_get_contents($catalog);
    $updated = preg_replace_callback('/\breturn\s*\[\s*\R/', static fn($match) => $match[0] . $record, $original, 1, $count);
    if ($count !== 1) {
        throw new RuntimeException("Controlla il formato del catalogo $catalog");
    }
    $temp = workDirectory() . '/catalog-' . bin2hex(random_bytes(6)) . '.tmp';
    $body = draftBody($section);
    try {
        if (file_put_contents($temp, $updated) !== strlen($updated)
            || !mkdir($assets, 0777, true) || !touch("$assets/.gitkeep")
            || ($section === 'strumenti' && file_put_contents("$assets/strumento.js", "// Logica locale dello strumento.\n") === false)
            || file_put_contents($file, $body) !== strlen($body)
            || file_get_contents($catalog) !== $original || !rename($temp, $catalog)) {
            throw new RuntimeException('Impossibile salvare la bozza.');
        }
    } catch (Throwable $e) {
        foreach ([$temp, $file, "$assets/.gitkeep", "$assets/strumento.js"] as $created) {
            if (is_file($created)) {
                unlink($created);
            }
        }
        if (is_dir($assets)) {
            rmdir($assets);
        }
        throw $e;
    }
    updateInventory();
    fclose($lock);
    $path = entryPath(['section' => $section, 'slug' => $slug]);
    echo "Bozza locale creata.\n$file\n$catalog\n$assets\nAnteprima: $path\n";
}
