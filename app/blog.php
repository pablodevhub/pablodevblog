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
        'winget-windows-11-guida-comandi-per-installare-software' => [
            'id' => '00020',
            'title' => 'Winget su Windows 11: guida pratica ai comandi per installare e aggiornare software',
            'description' => 'Winget è il gestore di pacchetti integrato in Windows 11 che permette di installare, aggiornare e rimuovere applicazioni da riga di comando. In questa guida trovi i comandi essenziali e alcuni utilizzi avanzati per automatizzare la gestione del software su una o più macchine.',
            'date' => '2026-07-23',
            'featuredImage' => [
                'file' => 'fimage.webp',
                'alt' => '',
            ],
        ],
        'docker-sandboxes-guida-pratica-per-eseguire-agenti-ai' => [
            'id' => '00019',
            'title' => 'Docker Sandboxes: la guida pratica per eseguire agenti AI in isolamento con sbx',
            'description' => 'Docker Sandboxes esegue agenti di coding AI come Claude Code o Codex dentro microVM isolate, con daemon Docker, filesystem e rete dedicati. Scopri come installare la CLI sbx, avviare la tua prima sandbox e gestire policy di rete e clone mode in pochi comandi.',
            'date' => '2026-07-14',
            'featuredImage' => [
                'file' => 'fimage.webp',
                'alt' => '',
            ],
        ],
        'docker-su-linux-e-primi-comandi' => [
            'id' => '00018',
            'title' => 'Docker su Linux e primi comandi',
            'description' => 'Guida pratica a Docker su Linux: installazione su Ubuntu, Debian, Fedora e RHEL, configurazione post installazione, comandi base per immagini, container, volumi, networking e Docker Compose.',
            'date' => '2026-06-09',
            'featuredImage' => [
                'file' => 'fimage.webp',
                'alt' => '',
            ],
        ],
        'gpg-su-linux-e-windows-guida-pratica-per-cifrare-file-e-gestire-chiavi' => [
            'id' => '00017',
            'title' => 'GPG su Linux e Windows: Guida Pratica per Cifrare File e Gestire Chiavi',
            'description' => 'Guida pratica a GPG su Linux e Windows: installazione, generazione e gestione delle chiavi, cifratura e decifratura di file, firme digitali e operazioni essenziali con OpenPGP.',
            'date' => '2026-06-08',
            'featuredImage' => [
                'file' => 'fimage.webp',
                'alt' => '',
            ],
        ],
        'condividere-cartelle-su-linux-con-samba-guida-pratica' => [
            'id' => '00016',
            'title' => 'Condividere cartelle su Linux con Samba: guida pratica',
            'description' => 'Guida pratica per condividere cartelle su Linux con Samba: installazione su Debian, Ubuntu e RHEL, configurazione di smb.conf, utenti Samba, firewall e accesso da Windows o altri sistemi Linux.',
            'date' => '2026-06-07',
            'featuredImage' => [
                'file' => 'fimage.webp',
                'alt' => '',
            ],
        ],
        'compilare-un-ambiente-lamp-da-sorgente-su-linux-rhel-e-debian-ubuntu' => [
            'id' => '00015',
            'title' => 'Compilare un ambiente LAMP da sorgente su Linux (RHEL e Debian/Ubuntu)',
            'description' => 'Come compilare un ambiente LAMP portabile da sorgente su Linux RHEL, Debian e Ubuntu: build di Apache, PHP e MariaDB, dipendenze, directory dedicate e configurazione senza toccare i pacchetti di sistema.',
            'date' => '2026-06-06',
            'featuredImage' => [
                'file' => 'fimage.webp',
                'alt' => '',
            ],
        ],
        'agenti-ai-guida-a-opencode-pi-coding-agent-e-kilo-code-cli' => [
            'id' => '00014',
            'title' => 'Agenti AI: Guida a OpenCode, Pi Coding Agent e Kilo Code CLI',
            'description' => 'Guida pratica a OpenCode, Pi Coding Agent e Kilo Code CLI: installazione, configurazione iniziale, comandi interni, agenti, sub-agenti e integrazione con servizi esterni per lo sviluppo assistito dall\'AI.',
            'date' => '2026-06-05',
            'featuredImage' => [
                'file' => 'fimage.webp',
                'alt' => '',
            ],
        ],
        'compilare-python-da-sorgente-su-linux-guida-per-rhel-e-debian-ubuntu' => [
            'id' => '00013',
            'title' => 'Compilare Python da sorgente su Linux: guida per RHEL e Debian/Ubuntu',
            'description' => 'Come compilare Python da sorgente su Linux RHEL, Debian e Ubuntu: dipendenze necessarie, download dei sorgenti, compilazione, installazione in una directory personalizzata e aggiornamento del PATH.',
            'date' => '2026-06-04',
            'featuredImage' => [
                'file' => 'fimage.webp',
                'alt' => '',
            ],
        ],
        'come-migrare-un-sito-wordpress-da-hosting-online-a-locale-guida-pratica-completa' => [
            'id' => '00012',
            'title' => 'Come Migrare un Sito WordPress da Hosting Online a Locale: Guida Pratica Completa',
            'description' => 'Guida completa per migrare un sito WordPress da hosting online a locale: backup di file e database, import in locale, modifica di wp-config.php, sostituzione URL e configurazione del virtual host Apache.',
            'date' => '2026-06-03',
            'featuredImage' => [
                'file' => 'fimage.webp',
                'alt' => '',
            ],
        ],
        'come-configurare-ssh-per-gestire-due-account-github-sullo-stesso-computer' => [
            'id' => '00011',
            'title' => 'Come configurare SSH per gestire due account GitHub sullo stesso computer',
            'description' => 'Come configurare SSH per usare due account GitHub sullo stesso computer: alias nel file ~/.ssh/config, test delle chiavi e conversione dei remote Git da HTTPS a SSH per evitare autenticazioni errate.',
            'date' => '2026-06-02',
            'featuredImage' => [
                'file' => 'fimage.webp',
                'alt' => '',
            ],
        ],
        'server-lamp-su-alma-linux-rocky-linux-oracle-linux-10' => [
            'id' => '00010',
            'sticky_toc' => true,
            'title' => 'Server LAMP su AlmaLinux, Rocky Linux, Oracle Linux 10 e Fedora 44',
            'description' => 'Guida LAMP su AlmaLinux, Rocky Linux, Oracle Linux 10 e Fedora 44: DNF, firewalld, SSH, Fail2ban, Apache, PHP-FPM, MariaDB, phpMyAdmin, WordPress e HTTPS, con repository distinti per distribuzione.',
            'date' => '2026-06-01',
            'featuredImage' => [
                'file' => 'fimage.webp',
                'alt' => '',
            ],
        ],
        'server-lamp-su-ubuntu-26-04-e-debian-13' => [
            'id' => '00009',
            'sticky_toc' => true,
            'title' => 'Server LAMP su Ubuntu 26.04 e Debian 13',
            'description' => 'Guida completa a LAMP su Ubuntu 26.04 LTS e Debian 13: rete NAT, UFW, SSH, Fail2ban, Apache, PHP-FPM, MariaDB 12.3, phpMyAdmin, WordPress e certificati HTTPS.',
            'date' => '2026-05-28',
            'featuredImage' => [
                'file' => 'fimage.webp',
                'alt' => '',
            ],
        ],
        'aggiungere-password-a-bitlocker' => [
            'id' => '00008',
            'title' => 'Aggiungere password a Bitlocker',
            'description' => 'Come aggiungere una password o PIN a BitLocker su Windows: attivazione delle policy corrette, uso degli enhanced PIN e comandi manage-bde per configurare e verificare la protezione del disco.',
            'date' => '2026-05-27',
            'featuredImage' => [
                'file' => 'devblog_win11bitlocker.webp',
                'alt' => '',
            ],
        ],
        'windows-subsystem-of-linux-in-windows-11' => [
            'id' => '00007',
            'title' => 'Windows Subsystem of Linux in Windows 11',
            'description' => 'Guida pratica a Windows Subsystem for Linux in Windows 11: installazione, gestione delle distro, configurazione di wsl.conf e .wslconfig, integrazione tra Windows e Linux e comandi essenziali per iniziare.',
            'date' => '2026-05-26',
            'featuredImage' => [
                'file' => 'devblog_win11-wsl.webp',
                'alt' => '',
            ],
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
        foreach (['public_visible', 'sticky_toc'] as $option) {
            if (array_key_exists($option, $article) && !is_bool($article[$option])) {
                throw new RuntimeException("$option must be a boolean for $slug.");
            }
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

function articleMarkup(string $file): array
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
