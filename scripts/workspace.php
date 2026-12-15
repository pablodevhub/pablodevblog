<?php

declare(strict_types=1);

function workDirectory(): string
{
    $dir = dirname(__DIR__) . '/storage/tmp';
    if (!is_dir($dir) && !mkdir($dir, 0777, true) && !is_dir($dir)) {
        throw new RuntimeException("Impossibile creare $dir.");
    }
    return $dir;
}

function acquireBuildLock()
{
    $lock = fopen(workDirectory() . '/.build.lock', 'c');
    if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
        throw new RuntimeException('Altra operazione in corso.');
    }
    return $lock;
}

// Derived local inventory. Editorial decisions and publication history are kept separately.
function updateInventory(?array $entries = null): void
{
    $target = dirname(__DIR__) . '/storage/editoriale/inventario.json';
    try {
        $entries ??= siteEntries();
        $inventory = [];
        foreach (SERVICES as $slug => $service) {
            $inventory[servicePath($slug)] = ['title' => $service['title'], 'section' => 'servizi'];
        }
        foreach ($entries as $entry) {
            if (in_array($entry['section'], ['blog-tecnico', 'progetti-tecnici'], true)) {
                continue;
            }
            $inventory[entryPath($entry)] = [
                'public_visible' => $entry['public_visible'] ?? true,
                'file' => 'content/' . $entry['section'] . '/' . basename($entry['file']),
            ] + array_intersect_key($entry, array_flip(['section', 'title', 'date', 'updated', 'service', 'related', 'home_order']));
        }
        $json = json_encode($inventory, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . PHP_EOL;
        if (!is_dir(dirname($target)) && !mkdir(dirname($target), 0777, true)) {
            throw new RuntimeException('Cartella editoriale non disponibile.');
        }
        $tmp = workDirectory() . '/inventory-' . bin2hex(random_bytes(6));
        if (file_put_contents($tmp, $json) !== strlen($json) || !rename($tmp, $target)) {
            throw new RuntimeException('Scrittura non riuscita.');
        }
    } catch (Throwable $e) {
        fwrite(STDERR, "Avviso: inventario locale non aggiornato. " . $e->getMessage() . PHP_EOL);
    } finally {
        if (isset($tmp) && is_file($tmp)) {
            unlink($tmp);
        }
    }
}
