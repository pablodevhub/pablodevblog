<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit(1);
}
require dirname(__DIR__) . '/app/bootstrap.php';
require __DIR__ . '/new-content.php';

function prompt(string $message): string
{
    echo $message;
    $line = fgets(STDIN);
    if ($line === false) {
        exit(0);
    }
    return trim($line);
}

function runCommand(array $command): void
{
    $process = proc_open($command, [1 => STDOUT, 2 => STDERR], $pipes, dirname(__DIR__), null, ['bypass_shell' => true]);
    if (!$process || proc_close($process) !== 0) {
        throw new RuntimeException('Comando non riuscito. Operazione interrotta.');
    }
}

while (true) {
    echo "\nPablo Servizi Web\n1. Commit e push su origin/master\n2. Build e deploy su GitHub Pages\n3. Crea nuovo contenuto\n4. Solo build\n0. Esci\n";
    try {
        $choice = prompt('Scelta: ');
        if (!in_array($choice, ['0', '1', '2', '3', '4'], true)) {
            echo "Scelta non valida.\n";
            continue;
        }
        switch ($choice) {
            case '0':
                exit(0);
            case '1':
                $message = prompt('Messaggio di commit (invio per annullare): ');
                if ($message === '') {
                    break;
                }
                runCommand(['git', 'add', '.']);
                runCommand(['git', 'commit', '-m', $message]);
                runCommand(['git', 'push', '-u', 'origin', 'master']);
                break;
            case '2':
            case '4':
                runCommand(['cmd.exe', '/d', '/c', 'scripts\build.bat']);
                if ($choice === '2') {
                    runCommand(['cmd.exe', '/d', '/c', 'scripts\deploy-github.bat']);
                }
                break;
            case '3':
                $sections = array_keys(SECTIONS);
                foreach ($sections as $i => $section) {
                    echo ($i + 1) . '. ' . SECTIONS[$section]['title'] . PHP_EOL;
                }
                $number = prompt('Tipo (invio per annullare): ');
                if ($number === '') {
                    break;
                }
                if (!ctype_digit($number) || !isset($sections[(int) $number - 1])) {
                    throw new RuntimeException('Sezione non valida.');
                }
                $section = $sections[(int) $number - 1];
                $service = null;
                if (in_array($section, ['strumenti', 'soluzioni'], true)) {
                    $services = array_keys(SERVICES);
                    foreach ($services as $i => $slug) {
                        echo ($i + 1) . '. ' . SERVICES[$slug]['title'] . PHP_EOL;
                    }
                    $parent = prompt('Servizio principale (invio per annullare): ');
                    if ($parent === '') {
                        break;
                    }
                    if (!ctype_digit($parent) || !isset($services[(int) $parent - 1])) {
                        throw new RuntimeException('Servizio non valido.');
                    }
                    $service = $services[(int) $parent - 1];
                }
                $title = prompt('Titolo (invio per annullare): ');
                if ($title !== '') {
                    createDraft($section, $title, $service);
                }
                break;
        }
    } catch (Throwable $error) {
        fwrite(STDERR, $error->getMessage() . PHP_EOL);
    }
}
