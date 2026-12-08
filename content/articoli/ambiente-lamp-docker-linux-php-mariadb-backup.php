<p>Questo articolo spiega come costruire un ambiente LAMP locale con Docker su Linux, partendo da una cartella vuota.
  Serve per sviluppare e fare debug di siti PHP come WordPress e Laravel senza installare nulla sul sistema operativo.
  Per ogni file trovi una breve spiegazione e poi il codice completo, da copiare così com’è. L’ho provato su Debian 13 e
  AlmaLinux 10. Password, nomi dei siti e indirizzi sono valori di esempio.</p>

<h2>Cosa deve fare l’ambiente</h2>
<ul>
  <li>Apache e PHP, con la versione scelta da un file di configurazione.</li>
  <li>MariaDB (ultima versione) e phpMyAdmin.</li>
  <li>Ogni errore o eccezione PHP sempre visibile, a video e in un file di log per ogni sito.</li>
  <li>Composer, Dart Sass e Node LTS (con nvm) già disponibili.</li>
  <li>Tutto dentro una sola cartella, <code>~/Lamp</code>, con tre script: gestione dei container (con creazione di
    nuovi siti), backup e restore.</li>
  <li>Siti raggiungibili da tutta la LAN, con la possibilità di limitarli alla sola macchina locale.</li>
</ul>

<h2>Prerequisiti</h2>
<p>Installa Docker Engine con il plugin Compose seguendo la guida ufficiale della tua distribuzione, poi aggiungi il tuo
  utente al gruppo <code>docker</code> ed esci e rientra nella sessione:</p>
<pre><code>sudo usermod -aG docker $USER</code></pre>
<p>Se durante la build i nomi di dominio non vengono risolti, imposta dei DNS pubblici per il demone Docker:</p>
<pre><code>sudo nano /etc/docker/daemon.json

{
    "dns": ["8.8.8.8", "8.8.4.4"]
}

sudo systemctl restart docker</code></pre>
<p>Sull’host servono anche gli strumenti per il formato di backup che sceglierai: <code>bzip2</code> (formato
  predefinito), <code>zip</code> e <code>unzip</code> per lo zip, 7-Zip (comando <code>7zz</code>, <code>7z</code> o
  <code>7za</code>) per il 7z. Per modificare il file hosts serve <code>sudo</code>.</p>

<h2>Passo 1: la struttura delle cartelle</h2>
<p>Alla fine avrai questa struttura:</p>
<pre><code>~/Lamp/
├── .env
├── docker-compose.yml
├── lamp_gestione.sh
├── backup_full.sh
├── restore_full.sh
├── apache/
│   ├── Dockerfile
│   ├── entrypoint.sh
│   ├── php.ini-custom
│   ├── env.list
│   └── vhosts/
│       └── 000-default.conf
├── www/      (i siti)
├── logs/     (log di Apache e PHP, uno per sito)
└── dbs/      (dump dei database)</code></pre>
<p>Crea le cartelle e il file <code>env.list</code>. La cartella <code>logs</code> va creata prima del primo avvio: se
  non esiste, Docker la crea come root e poi non potrai cancellarne facilmente il contenuto.</p>
<pre><code>mkdir -p ~/Lamp/apache/vhosts ~/Lamp/www ~/Lamp/logs ~/Lamp/dbs
cd ~/Lamp
touch apache/env.list</code></pre>

<h2>Passo 2: il file .env</h2>
<p>Contiene le variabili lette da Compose e dagli script. <code>USER_UID</code> e <code>USER_GID</code> devono
  coincidere con il tuo utente (<code>id -u</code> e <code>id -g</code>): servono a far sì che i file creati dal
  container appartengano a te. <code>PHP_VERSION</code> permette di cambiare versione di PHP senza toccare il
  Dockerfile. <code>BACKUP_FORMAT</code> sceglie il formato dei backup: <code>zip</code>, <code>bz2</code> o
  <code>7z</code>.</p>
<pre><code>USER_UID=1000
USER_GID=1000
PHP_VERSION=8.6
# Formato dei backup creati da backup_full.sh: zip | bz2 | 7z
BACKUP_FORMAT=bz2</code></pre>

<h2>Passo 3: docker-compose.yml</h2>
<p>Tre servizi sulla stessa rete: Apache con PHP (costruito dal Dockerfile), MariaDB e phpMyAdmin. Alcuni punti da
  notare:</p>
<ul>
  <li><strong>Tre cartelle dell’host montate nel container</strong>: i siti (<code>www</code>), i virtualhost
    (<code>apache/vhosts</code>) e i log (<code>logs</code>). Restano sull’host anche se cancelli i container.</li>
  <li><strong>I dati di MariaDB</strong> stanno in un volume Docker, non in una cartella: per questo i backup usano i
    dump.</li>
  <li><strong>Le porte</strong> sono aperte a tutta la LAN. Per limitarle alla sola macchina locale commenta la riga
    <code>"8001:80"</code> e scommenta quella con <code>127.0.0.1</code> (lo stesso vale per phpMyAdmin). Vale per tutti
    i siti insieme.</li>
  <li><strong>Immagine e comandi di MariaDB</strong>: gli script usano solo <code>mariadb</code> e
    <code>mariadb-dump</code>. I nomi delle estensioni PHP <code>pdo_mysql</code> e <code>mysqli</code> restano quelli,
    ma funzionano con MariaDB.</li>
  <li><strong>La password</strong> è un segnaposto: sostituiscila (vedi sotto). Viene applicata solo quando il volume
    del database viene creato per la prima volta.</li>
  <li><strong>Il blocco <code>x-logging</code></strong> limita la dimensione dei log che Docker conserva per i
    container. I log di Apache non ne fanno parte, perché finiscono nella cartella <code>logs</code>.</li>
</ul>
<pre data-code-preview><code>x-logging: &amp;default-logging
  driver: json-file
  options:
    max-size: "10m"
    max-file: "3"

services:
  apache:
    build:
      context: ./apache
      dockerfile: Dockerfile
      args:
        PHP_VERSION: ${PHP_VERSION:-8.6}
    container_name: lamp_apache
    restart: unless-stopped
    env_file:
      - ./apache/env.list
    environment:
      USER_UID: ${USER_UID}
      USER_GID: ${USER_GID}
    ports:
      # Raggiungibile da tutta la LAN (comportamento attivo)
      - "8001:80"
      # Solo dalla macchina locale: commenta la riga sopra e scommenta questa
      # - "127.0.0.1:8001:80"
    volumes:
      - ./www:/var/www/html
      - ./apache/vhosts:/etc/apache2/sites-enabled
      # Log di Apache e PHP (uno per sito) salvati sull'host, restano anche se i container vengono cancellati
      - ./logs:/var/log/apache2
    depends_on:
      - mariadb
    networks:
      - lamp_network
    logging: *default-logging

  mariadb:
    image: mariadb:latest
    container_name: lamp_mariadb
    restart: unless-stopped
    environment:
      MARIADB_ROOT_PASSWORD: "CAMBIA_PASSWORD_DB"
    volumes:
      - mariadb_data:/var/lib/mysql
    networks:
      - lamp_network
    logging: *default-logging

  phpmyadmin:
    image: phpmyadmin:latest
    container_name: lamp_phpmyadmin
    restart: unless-stopped
    environment:
      PMA_HOST: mariadb
      PMA_PORT: 3306
      UPLOAD_LIMIT: 128M
    ports:
      # Raggiungibile da tutta la LAN (comportamento attivo)
      - "8000:80"
      # Solo dalla macchina locale: commenta la riga sopra e scommenta questa
      # - "127.0.0.1:8000:80"
    depends_on:
      - mariadb
    networks:
      - lamp_network
    logging: *default-logging

networks:
  lamp_network:
    driver: bridge

volumes:
  mariadb_data:</code></pre>

<h2>Passo 4: il Dockerfile</h2>
<p>È il file più lungo. Questi sono i punti importanti, nell’ordine in cui compaiono:</p>
<ul>
  <li><strong>Versione di PHP come parametro</strong>: <code>ARG PHP_VERSION</code> prima di <code>FROM</code> sceglie
    l’immagine. Un <code>ARG</code> dichiarato prima di <code>FROM</code> non è visibile dopo, quindi viene
    ridichiarato.</li>
  <li><strong>Pacchetti di sistema</strong>: le librerie per compilare le estensioni, <code>git</code>,
    <code>unzip</code> e <code>mariadb-client</code> (i comandi <code>mariadb</code> e <code>mariadb-dump</code>).</li>
  <li><strong>Estensioni una alla volta, con <code>-j1</code></strong>: compilarle in parallelo (soprattutto
    <code>intl</code>, che usa ICU) può esaurire la RAM di una macchina virtuale o di un PC con poca memoria, e la build
    si ferma con errori come <code>cp: cannot stat 'modules/*'</code>. Con un <code>RUN</code> per estensione la cache
    di Docker permette anche di ripartire dall’ultima compilata.</li>
  <li><strong>OPcache non si installa</strong>: dalla 8.5 è integrato nel core e
    <code>docker-php-ext-install opcache</code> dà errore. <code>mbstring</code> è elencato esplicitamente perché nelle
    immagini 8.6 non è più compilato di default.</li>
  <li><strong>Imagick solo se c’è <code>pecl</code></strong>: il controllo permette di usare lo stesso Dockerfile con
    più versioni di PHP; dove <code>pecl</code> non c’è, Imagick viene saltato e la build prosegue.</li>
  <li><strong>Composer, Sass e Node sempre aggiornati</strong>: Composer arriva dall’immagine
    <code>composer:latest</code>; Dart Sass e nvm vengono scaricati nell’ultima versione pubblicata su GitHub al momento
    della build; <code>nvm install --lts</code> installa l’ultima Node LTS. Per bloccare Sass a una versione si passa
    <code>--build-arg DART_SASS_VERSION=x.y.z</code>.</li>
  <li><strong>nvm nella home di <code>www-data</code></strong> (<code>/var/www/.nvm</code>), così appartiene all’utente
    con cui lavorerai. Il link <code>current</code> e la variabile <code>PATH</code> rendono <code>node</code> e
    <code>npm</code> disponibili anche con <code>docker exec</code> non interattivo.</li>
  <li><strong><code>safe.directory</code> di Git</strong> evita l’errore «dubious ownership» sui progetti montati
    dall’host.</li>
  <li><strong>Moduli Apache</strong>: <code>rewrite</code> serve ai permalink di WordPress e alle rotte di Laravel.</li>
</ul>
<details>
  <summary>Imagick e PHP 8.6</summary>
  <p>Al momento in cui scrivo le immagini ufficiali 8.6 risultano senza <code>pecl</code> e per Imagick non ho trovato
    una release verificata per quella versione, quindi con 8.6 lo salto. Se ti serve Imagick (ad esempio per WordPress)
    imposta <code>PHP_VERSION=8.5</code> nel <code>.env</code> e ricostruisci. Controlla sempre cosa è stato installato
    con <code>docker exec lamp_apache php -m</code>.</p>
</details>
<p>Salva il file come <code>apache/Dockerfile</code>:</p>
<pre data-code-preview><code>ARG PHP_VERSION=8.6
FROM php:${PHP_VERSION}-apache

# Un ARG dichiarato prima di FROM non è visibile dopo: lo ridichiaro nello stage
ARG PHP_VERSION

# --- Dipendenze di sistema per compilare le estensioni PHP ---
# mariadb-client: fornisce i comandi mariadb, mariadb-dump, ecc.
RUN apt-get update &amp;&amp; apt-get install -y --no-install-recommends \
    libzip-dev \
    libicu-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libwebp-dev \
    libmagickwand-dev \
    libonig-dev \
    libxml2-dev \
    unzip \
    git \
    less \
    nano \
    mariadb-client \
    &amp;&amp; rm -rf /var/lib/apt/lists/*

# --- Configurazione ed installazione estensioni PHP ---
# Installiamo in gruppi piccoli e con -j1: compilare molte estensioni "pesanti"
# (es. intl/ICU) in parallelo può esaurire la RAM durante la build
# ("cp: cannot stat 'modules/*'").
# (pdo_mysql e mysqli sono i nomi delle estensioni PHP: funzionano con MariaDB)
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp

RUN docker-php-ext-install -j1 pdo_mysql
RUN docker-php-ext-install -j1 mysqli
RUN docker-php-ext-install -j1 intl
RUN docker-php-ext-install -j1 zip
RUN docker-php-ext-install -j1 gd
RUN docker-php-ext-install -j1 exif
# NOTA: OPcache è integrato nel core (da PHP 8.5): non va installato con
# docker-php-ext-install. Si configura via php.ini-custom.
RUN docker-php-ext-install -j1 bcmath
RUN docker-php-ext-install -j1 soap
# NOTA: da PHP 8.6 mbstring non è più compilato di default nell'immagine.
RUN docker-php-ext-install -j1 mbstring
RUN docker-php-ext-install -j1 xml

# Imagick: da PHP 8.6 le immagini non hanno più pecl e non c'è una release
# upstream verificata per 8.6. Si installa solo se pecl è disponibile (8.5).
RUN if command -v pecl &gt;/dev/null 2&gt;&amp;1; then \
        pecl install imagick &amp;&amp; docker-php-ext-enable imagick; \
    else \
        echo "&gt;&gt;&gt; pecl non disponibile (PHP ${PHP_VERSION}): Imagick saltato"; \
    fi

# --- Composer (ultima versione) ---
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
# Permette di lanciare composer anche come root (docker exec senza -u)
ENV COMPOSER_ALLOW_SUPERUSER=1

# --- Git: evita "dubious ownership" sui progetti montati dall'host ---
RUN git config --system --add safe.directory '*'

# --- Dart Sass (standalone binary, ultima versione) ---
# "latest" = ultima release pubblicata su GitHub al momento della build.
# Per bloccare una versione: --build-arg DART_SASS_VERSION=x.y.z
ARG DART_SASS_VERSION=latest
RUN ARCH=$(dpkg --print-architecture) \
    &amp;&amp; case "$ARCH" in \
         amd64) SASS_ARCH="x64" ;; \
         arm64) SASS_ARCH="arm64" ;; \
         *) echo "Architettura non supportata: $ARCH" &amp;&amp; exit 1 ;; \
       esac \
    &amp;&amp; if [ "$DART_SASS_VERSION" = "latest" ]; then \
         DART_SASS_VERSION="$(curl -fsSLI -o /dev/null -w '%{url_effective}' https://github.com/sass/dart-sass/releases/latest | sed 's#.*/tag/##')"; \
       fi \
    &amp;&amp; echo "$DART_SASS_VERSION" | grep -E '^[0-9]+\.[0-9]+\.[0-9]+$' &gt;/dev/null \
    &amp;&amp; echo "&gt;&gt;&gt; Dart Sass ${DART_SASS_VERSION}" \
    &amp;&amp; curl -fsSL "https://github.com/sass/dart-sass/releases/download/${DART_SASS_VERSION}/dart-sass-${DART_SASS_VERSION}-linux-${SASS_ARCH}.tar.gz" -o /tmp/dart-sass.tar.gz \
    &amp;&amp; tar -xzf /tmp/dart-sass.tar.gz -C /usr/local \
    &amp;&amp; ln -s /usr/local/dart-sass/sass /usr/local/bin/sass \
    &amp;&amp; rm /tmp/dart-sass.tar.gz

# --- Node.js LTS tramite nvm (ultima versione di nvm, ultima LTS di Node) ---
# nvm sta nella home di www-data (/var/www/.nvm): l'entrypoint cambia l'UID di
# www-data e usermod riallinea da solo il proprietario dei file nella home.
# La versione di nvm è l'ultimo tag stabile del repository al momento della build.
ENV NVM_DIR=/var/www/.nvm
RUN NVM_VERSION="$(git ls-remote --tags --refs https://github.com/nvm-sh/nvm.git 'v*' \
        | sed 's#.*refs/tags/v##' | grep -E '^[0-9]+\.[0-9]+\.[0-9]+$' | sort -V | tail -n1)" \
    &amp;&amp; [ -n "$NVM_VERSION" ] \
    &amp;&amp; echo "&gt;&gt;&gt; nvm ${NVM_VERSION}" \
    &amp;&amp; git clone --depth 1 --branch "v${NVM_VERSION}" https://github.com/nvm-sh/nvm.git "$NVM_DIR" \
    &amp;&amp; bash -c 'source "$NVM_DIR/nvm.sh" \
        &amp;&amp; nvm install --lts \
        &amp;&amp; nvm alias default "lts/*" \
        &amp;&amp; ln -sfn "$(dirname "$(dirname "$(nvm which default)")")" "$NVM_DIR/current"' \
    &amp;&amp; printf '%s\n' \
        'export NVM_DIR=/var/www/.nvm' \
        '[ -s "$NVM_DIR/nvm.sh" ] &amp;&amp; . "$NVM_DIR/nvm.sh"' &gt;&gt; /etc/bash.bashrc \
    &amp;&amp; chown -R www-data:www-data /var/www
# node/npm/npx disponibili anche con "docker exec" non interattivo
ENV PATH="${NVM_DIR}/current/bin:${PATH}"

# --- Moduli Apache necessari per i permalink di WordPress e simili ---
RUN a2enmod rewrite headers expires
RUN echo "ServerName localhost" &gt;&gt; /etc/apache2/apache2.conf

# --- php.ini ottimizzato per WordPress / CMS moderni ---
COPY php.ini-custom /usr/local/etc/php/conf.d/zz-custom.ini

# --- Entrypoint per allineare UID/GID di www-data a quelli dell'host ---
COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

WORKDIR /var/www/html

ENTRYPOINT ["entrypoint.sh"]
CMD ["apache2-foreground"]</code></pre>

<h2>Passo 5: allineare gli utenti con entrypoint.sh</h2>
<p>Apache lavora come <code>www-data</code>. Se il suo UID non coincide con il tuo, i file creati dal container nelle
  cartelle montate risultano di un altro utente e li modifichi solo con <code>sudo</code>. All’avvio del container
  questo script allinea UID e GID di <code>www-data</code> a quelli del <code>.env</code> e poi lancia il comando del
  container (<code>exec "$@"</code>). Salvalo come <code>apache/entrypoint.sh</code>:</p>
<pre data-code-preview><code>#!/bin/bash
set -e

USER_ID=${USER_UID:-1000}
GROUP_ID=${USER_GID:-1000}

CURRENT_UID=$(id -u www-data)
CURRENT_GID=$(id -g www-data)

if [ "$CURRENT_GID" != "$GROUP_ID" ]; then
    groupmod -o -g "$GROUP_ID" www-data
fi

if [ "$CURRENT_UID" != "$USER_ID" ]; then
    usermod -o -u "$USER_ID" www-data
fi

exec "$@"</code></pre>

<h2>Passo 6: PHP con gli errori sempre visibili</h2>
<p>È un ambiente di debug: voglio vedere tutto, anche i deprecation notice. Con <code>error_reporting = E_ALL</code>,
  <code>display_errors</code> e <code>log_errors</code> attivi, un’eccezione non gestita (che è un errore fatale)
  compare nella pagina e nel log del sito. <code>error_log</code> resta volutamente non impostato: con Apache gli errori
  PHP vanno nell’<code>ErrorLog</code> del virtualhost, cioè nel file <code>logs/nomesito-error.log</code> sull’host.
  <code>opcache.revalidate_freq=0</code> fa vedere subito le modifiche ai file. Salvalo come
  <code>apache/php.ini-custom</code>:</p>
<pre data-code-preview><code>; --- Limiti ---
memory_limit = 256M
upload_max_filesize = 128M
post_max_size = 128M
max_execution_time = 300
max_input_time = 300
max_input_vars = 3000
date.timezone = Europe/Rome

; --- OPcache (ambiente di debug: le modifiche ai file sono subito visibili) ---
opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=8
opcache.max_accelerated_files=10000
opcache.validate_timestamps=1
opcache.revalidate_freq=0

; --- Errori: mostrare SEMPRE tutto (ambiente di debug, mai in produzione) ---
error_reporting = E_ALL
display_errors = On
display_startup_errors = On
log_errors = On
; error_log volutamente NON impostato: sotto Apache gli errori PHP vanno
; nell'ErrorLog del vhost, cioè nel file logs/&lt;sito&gt;-error.log sull'host.</code></pre>
<p>Le applicazioni hanno anche i loro interruttori di debug: in WordPress <code>WP_DEBUG</code> e
  <code>WP_DEBUG_DISPLAY</code> in <code>wp-config.php</code>, in Laravel <code>APP_DEBUG=true</code> nel
  <code>.env</code> del sito.</p>

<h2>Passo 7: virtualhost di default e variabili dei siti</h2>
<p>In <code>apache/vhosts</code> c’è un file <code>.conf</code> per sito. Quello di default risponde su
  <code>localhost</code> e serve la cartella <code>www</code>. Ogni sito ha il suo file di errori e il suo file di
  accessi: poiché <code>/var/log/apache2</code> è montata su <code>./logs</code>, compaiono sull’host e restano anche se
  cancelli i container. I virtualhost dei nuovi siti li crea lo script di gestione (Passo 8) con lo stesso schema. Salva
  questo come <code>apache/vhosts/000-default.conf</code>:</p>
<pre data-code-preview><code>&lt;VirtualHost *:80&gt;
    ServerName localhost
    DocumentRoot /var/www/html

    &lt;Directory /var/www/html&gt;
        DirectoryIndex index.php index.html
        Options +Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    &lt;/Directory&gt;

    # Log di questo sito: cartella logs/ dell'host (un file di errori e uno di accessi per sito)
    ErrorLog ${APACHE_LOG_DIR}/localhost-error.log
    CustomLog ${APACHE_LOG_DIR}/localhost-access.log combined
&lt;/VirtualHost&gt;</code></pre>
<p>Il file <code>apache/env.list</code> contiene le variabili d’ambiente che i siti leggono (chiavi API e simili), una
  per riga nel formato <code>NOME=valore</code>. Può contenere anche un solo esempio:</p>
<pre><code># Variabili d'ambiente passate ai siti (formato NOME=valore)
APP_API_KEY=valore_di_esempio</code></pre>

<h2>Passo 8: gli script</h2>
<p>Prima di salvarli, scegli la password di MariaDB e sostituisci il segnaposto in tutti i file che lo contengono. Usa
  una password semplice, senza i caratteri <code>/</code>, <code>&amp;</code> e <code>\</code>:</p>
<pre><code>cd ~/Lamp
sed -i 's/CAMBIA_PASSWORD_DB/la_tua_password/' docker-compose.yml lamp_gestione.sh backup_full.sh restore_full.sh</code></pre>
<p>Dopo aver creato i tre script, rendili eseguibili (e, se li hai scritti su Windows, converti le fine riga con
  <code>dos2unix</code>):</p>
<pre><code>chmod 755 lamp_gestione.sh backup_full.sh restore_full.sh apache/entrypoint.sh</code></pre>

<h3>lamp_gestione.sh: avvio, stop, ricostruzione e nuovo sito</h3>
<p>Un solo menu con quattro opzioni:</p>
<ol>
  <li><strong>Avvia</strong> i container, se non sono già avviati.</li>
  <li><strong>Ferma</strong> i container, se sono avviati.</li>
  <li><strong>Ricostruisci da zero</strong>, con le immagini aggiornate. Serve per aggiornare tutto (nuova MariaDB,
    nuova Node LTS, ecc.) o per cambiare versione di PHP dopo aver modificato <code>PHP_VERSION</code> nel
    <code>.env</code>. Lo script propone prima un backup completo, poi scarica le immagini e ricostruisce quella di
    Apache senza cache, salva i database in <code>dbs/</code>, cancella container, rete e volumi
    (<code>docker compose down -v</code>) e le immagini e la cache di build vecchie, ricrea i container e reimporta i
    database. Pull e build vengono fatti <em>prima</em> di cancellare qualcosa: se falliscono, l’ambiente è ancora
    intatto. Il resto della cartella (<code>www</code>, configurazioni, log) non viene toccato.</li>
  <li><strong>Nuovo sito</strong>. Chiede un nome (minuscole, numeri e trattini) e crea la cartella
    <code>www/nome</code> con un <code>index.php</code> che stampa il nome, il virtualhost
    <code>apache/vhosts/nome.conf</code> con i suoi due file di log e la voce <code>127.0.0.1 nome.local</code> nel file
    hosts, poi ricarica Apache. Non sovrascrive mai un sito o un conf esistente.</li>
</ol>
<p>Per il file hosts lo script lavora solo dentro un blocco che crea in fondo al file la prima volta:</p>
<pre><code># BEGIN LAMP SITES (gestita da lamp_gestione.sh)
127.0.0.1 nome.local
# END LAMP SITES</code></pre>
<p>Le due righe di marcatura servono a ritrovare il punto in cui inserire le nuove voci: non vanno cancellate. Se una
  delle due manca, lo script non modifica il file e ti stampa la riga da aggiungere a mano. Prima di ogni modifica salva
  una copia in <code>/etc/hosts.lamp.bak</code> e non duplica i domini già presenti. Per raggiungere un sito da altri PC
  della LAN, aggiungi nel loro file hosts una riga con l’indirizzo IP del server (per esempio
  <code>192.0.2.10 nome.local</code>). Salva lo script come <code>lamp_gestione.sh</code>:</p>
<pre data-code-preview><code>#!/bin/bash
#
# lamp_gestione.sh - gestione dei container dell'ambiente LAMP
#   1) Avvia i container (se non sono già avviati)
#   2) Ferma i container (se sono avviati)
#   3) Ricostruisce tutto da zero con le immagini aggiornate
#   4) Nuovo sito: crea cartella, virtualhost Apache e voce nel file hosts

set -uo pipefail

LAMP_DIR="$HOME/Lamp"
CONTAINERS=(lamp_apache lamp_mariadb lamp_phpmyadmin)
DB_CONTAINER="lamp_mariadb"
DB_USER="root"
DB_PASS="CAMBIA_PASSWORD_DB"
APACHE_CONTAINER="lamp_apache"

# --- Nuovo sito ---
DOMAIN_SUFFIX="local"                    # il sito "nome" risponde su nome.local
APACHE_PORT="8001"                       # porta pubblicata in docker-compose.yml (solo per il messaggio finale)
HOSTS_FILE="${HOSTS_FILE:-/etc/hosts}"
HOSTS_IP="127.0.0.1"
# Sezione del file hosts gestita da questo script: le voci dei siti vengono aggiunte solo qui dentro
HOSTS_BEGIN="# BEGIN LAMP SITES (gestita da lamp_gestione.sh)"
HOSTS_END="# END LAMP SITES"

cd "$LAMP_DIR" || { echo "ERRORE: cartella $LAMP_DIR non trovata" &gt;&amp;2; exit 1; }

error_exit() {
    echo "ERRORE: $1" &gt;&amp;2
    exit 1
}

is_running() {
    [ "$(docker inspect -f '{{.State.Running}}' "$1" 2&gt;/dev/null || true)" = "true" ]
}

count_running() {
    local n=0 c
    for c in "${CONTAINERS[@]}"; do
        if is_running "$c"; then n=$((n+1)); fi
    done
    echo "$n"
}

wait_db() {
    local i
    for i in $(seq 1 60); do
        if docker exec "$DB_CONTAINER" mariadb -u"$DB_USER" -p"$DB_PASS" -e "SELECT 1" &gt;/dev/null 2&gt;&amp;1; then
            return 0
        fi
        sleep 2
    done
    return 1
}

ask() {      # ask "domanda" [default s|n] -&gt; 0 se risposta sì
    local def="${2:-n}" prompt answer
    if [ "$def" = "s" ]; then prompt="[S/n]"; else prompt="[s/N]"; fi
    read -r -p "$1 $prompt: " answer
    answer="${answer:-$def}"
    [[ "$answer" =~ ^[sS]$ ]]
}

# --- 1. Avvio ---
do_start() {
    mkdir -p "$LAMP_DIR/logs" "$LAMP_DIR/dbs"
    if [ "$(count_running)" -eq "${#CONTAINERS[@]}" ]; then
        echo "I container sono già tutti avviati."
        return 0
    fi
    echo "-&gt; Avvio i container..."
    docker compose up -d || error_exit "Avvio fallito"
    docker compose ps
}

# --- 2. Stop ---
do_stop() {
    if [ "$(count_running)" -eq 0 ]; then
        echo "I container sono già fermi."
        return 0
    fi
    echo "-&gt; Fermo i container..."
    docker compose stop || error_exit "Stop fallito"
    docker compose ps
}

# --- 3. Ricostruzione da zero ---
do_rebuild() {
    local php_ver
    php_ver="$(grep -E '^PHP_VERSION=' "$LAMP_DIR/.env" 2&gt;/dev/null | tail -n1 | cut -d= -f2)"
    php_ver="${php_ver:-8.6}"

    echo "Ricostruzione da zero (PHP ${php_ver}, versione letta da .env)."
    echo "La procedura:"
    echo "  1. scarica le immagini aggiornate e ricostruisce apache senza cache"
    echo "  2. salva i database in $LAMP_DIR/dbs"
    echo "  3. cancella container, rete, volumi, immagini e cache di build vecchi"
    echo "  4. ricrea tutti i container e reimporta i database"
    echo "Tutto il resto in $LAMP_DIR (www, configurazioni, log, ecc.) resta com'è."
    echo ""

    if ask "Eseguire prima backup_full.sh per salvare tutto?" s; then
        if ! "$LAMP_DIR/backup_full.sh"; then
            ask "Il backup è fallito. Continuare comunque?" n || { echo "Annullato."; return 1; }
        fi
    fi

    ask "Procedere con la ricostruzione?" n || { echo "Annullato."; return 0; }

    mkdir -p "$LAMP_DIR/logs" "$LAMP_DIR/dbs"

    # Prima di cancellare qualsiasi cosa: se scaricamento o build falliscono, l'ambiente resta intatto
    echo "-&gt; Scarico le immagini aggiornate..."
    docker compose pull mariadb phpmyadmin || error_exit "Pull delle immagini fallito (nulla è stato cancellato)"
    echo "-&gt; Ricostruisco l'immagine apache da zero..."
    docker compose build --pull --no-cache apache || error_exit "Build fallita (nulla è stato cancellato)"

    echo "-&gt; Salvo i database..."
    "$LAMP_DIR/backup_full.sh" --solo-db || error_exit "Dump dei database fallito (nulla è stato cancellato)"

    echo "-&gt; Cancello container, rete e volumi..."
    docker compose down -v --remove-orphans || error_exit "docker compose down fallito"

    # Le immagini appena scaricate/costruite hanno preso i tag: quelle vecchie ora sono senza tag e senza container
    echo "-&gt; Cancello le immagini e la cache di build vecchie..."
    docker image prune -f &gt;/dev/null
    docker builder prune -f &gt;/dev/null

    echo "-&gt; Ricreo i container..."
    docker compose up -d || error_exit "Avvio fallito. I dump dei database sono in $LAMP_DIR/dbs"

    echo "-&gt; Attendo MariaDB..."
    wait_db || error_exit "MariaDB non risponde. I dump dei database sono in $LAMP_DIR/dbs"

    local f count=0
    shopt -s nullglob
    for f in "$LAMP_DIR"/dbs/*.sql; do
        echo "-&gt; Import di $(basename "$f")"
        docker exec -i "$DB_CONTAINER" mariadb -u"$DB_USER" -p"$DB_PASS" &lt; "$f" \
            || error_exit "Import di $(basename "$f") fallito (il dump resta in dbs/)"
        count=$((count+1))
    done
    echo "-&gt; ${count} database reimportati"

    echo ""
    echo "== Ricostruzione completata. Versioni installate =="
    docker exec lamp_apache php -v 2&gt;/dev/null | head -n1 || true
    echo "node $(docker exec lamp_apache node -v 2&gt;/dev/null || echo '?')"
    echo "sass $(docker exec lamp_apache sass --version 2&gt;/dev/null || echo '?')"
    docker exec lamp_apache composer --version 2&gt;/dev/null | head -n1 || true
    docker exec "$DB_CONTAINER" mariadb --version 2&gt;/dev/null || true
}

# --- 4. Nuovo sito ---

# Aggiunge "IP dominio" nella sezione LAMP SITES del file hosts (la crea se non esiste)
add_hosts_entry() {
    local domain="$1" line esc tmp sudo_cmd=""
    line="${HOSTS_IP} ${domain}"
    esc="${domain//./\\.}"

    if grep -Eq "^[^#]*[[:space:]]${esc}([[:space:]]|\$)" "$HOSTS_FILE" 2&gt;/dev/null; then
        echo "   (${domain} è già presente in ${HOSTS_FILE}: non aggiungo nulla)"
        return 0
    fi

    local has_begin=0 has_end=0
    grep -qxF "$HOSTS_BEGIN" "$HOSTS_FILE" 2&gt;/dev/null &amp;&amp; has_begin=1
    grep -qxF "$HOSTS_END" "$HOSTS_FILE" 2&gt;/dev/null &amp;&amp; has_end=1
    if [ $((has_begin + has_end)) -eq 1 ]; then
        echo "[ATTENZIONE] La sezione LAMP SITES in ${HOSTS_FILE} è incompleta (manca BEGIN o END): non la modifico." &gt;&amp;2
        return 1
    fi

    tmp="$(mktemp)"
    if [ "$has_begin" -eq 1 ]; then
        awk -v end="$HOSTS_END" -v line="$line" '$0 == end { print line } { print }' "$HOSTS_FILE" &gt; "$tmp"
    else
        { cat "$HOSTS_FILE"; printf '\n%s\n%s\n%s\n' "$HOSTS_BEGIN" "$line" "$HOSTS_END"; } &gt; "$tmp"
    fi

    if [ "$(id -u)" -ne 0 ]; then
        sudo_cmd="sudo"
        echo "   Per modificare ${HOSTS_FILE} serve sudo (potrebbe chiedere la password)."
    fi
    # copia di sicurezza del file hosts prima della modifica
    $sudo_cmd cp "$HOSTS_FILE" "${HOSTS_FILE}.lamp.bak" \
        &amp;&amp; $sudo_cmd cp "$tmp" "$HOSTS_FILE" \
        || { rm -f "$tmp"; return 1; }
    rm -f "$tmp"
    echo "   Aggiunta in ${HOSTS_FILE}: ${line}"
}

do_new_site() {
    local name domain site_dir conf_file

    read -r -p "Nome del nuovo sito (minuscole, numeri e trattini, es. miosito): " name
    if ! [[ "$name" =~ ^[a-z0-9]([a-z0-9-]{0,38}[a-z0-9])?$ ]]; then
        error_exit "Nome non valido: usa solo lettere minuscole, numeri e trattini (non all'inizio/fine), max 40 caratteri"
    fi

    domain="${name}.${DOMAIN_SUFFIX}"
    site_dir="$LAMP_DIR/www/${name}"
    conf_file="$LAMP_DIR/apache/vhosts/${name}.conf"

    [ -e "$site_dir" ]  &amp;&amp; error_exit "La cartella $site_dir esiste già"
    [ -e "$conf_file" ] &amp;&amp; error_exit "Il file $conf_file esiste già"

    echo "-&gt; Creo la cartella del sito: $site_dir"
    mkdir -p "$site_dir" || error_exit "Impossibile creare $site_dir"
    printf '&lt;?php\necho %s;\n' "'${name}'" &gt; "$site_dir/index.php" \
        || error_exit "Impossibile creare $site_dir/index.php"

    echo "-&gt; Creo il virtualhost: $conf_file"
    cat &gt; "$conf_file" &lt;&lt;CONF || error_exit "Impossibile creare $conf_file"
&lt;VirtualHost *:80&gt;
    ServerName ${domain}
    DocumentRoot /var/www/html/${name}
    &lt;Directory /var/www/html/${name}&gt;
        DirectoryIndex index.php index.html
        Options FollowSymLinks
        AllowOverride All
        Require all granted
    &lt;/Directory&gt;

    # Log di questo sito: cartella logs/ dell'host (un file di errori e uno di accessi per sito)
    ErrorLog \${APACHE_LOG_DIR}/${name}-error.log
    CustomLog \${APACHE_LOG_DIR}/${name}-access.log combined
&lt;/VirtualHost&gt;
CONF

    echo "-&gt; Aggiungo ${domain} al file hosts..."
    local hosts_ok=true
    add_hosts_entry "$domain" || hosts_ok=false

    if is_running "$APACHE_CONTAINER"; then
        if docker exec "$APACHE_CONTAINER" apache2ctl graceful &gt;/dev/null 2&gt;&amp;1; then
            echo "-&gt; Apache ricaricato"
        else
            echo "[ATTENZIONE] Reload di Apache non riuscito: prova 'docker compose restart apache'"
        fi
    else
        echo "-&gt; Apache non è in esecuzione: il virtualhost sarà letto al prossimo avvio."
    fi

    echo ""
    echo "== Sito creato =="
    echo "  Cartella : $site_dir"
    echo "  Conf     : $conf_file"
    echo "  Log      : $LAMP_DIR/logs/${name}-error.log e ${name}-access.log"
    echo "  Indirizzo: http://${domain}:${APACHE_PORT}"
    if [ "$hosts_ok" = false ]; then
        echo ""
        echo "[ATTENZIONE] La voce nel file hosts NON è stata aggiunta. Aggiungi a mano questa riga:"
        echo "  ${HOSTS_IP} ${domain}"
    fi
}

echo "=== Gestione LAMP ==="
echo "  1) Avvia i container"
echo "  2) Ferma i container"
echo "  3) Ricostruisci tutto da zero (immagini aggiornate)"
echo "  4) Nuovo sito (new site)"
read -r -p "Scelta [1-4]: " SCELTA

case "$SCELTA" in
    1) do_start ;;
    2) do_stop ;;
    3) do_rebuild ;;
    4) do_new_site ;;
    *) echo "Scelta non valida." ; exit 1 ;;
esac</code></pre>

<h3>backup_full.sh: backup di siti, database e virtualhost</h3>
<p>Quello che si salva sono i siti, i database e i virtualhost, non l’ambiente Docker (quello si ricrea dai file di
  questo articolo).</p>
<table>
  <caption>Contenuto dell’archivio di backup</caption>
  <thead>
    <tr><th scope="col">Cartella nell’archivio</th><th scope="col">Cosa contiene</th></tr>
  </thead>
  <tbody>
    <tr><th scope="row"><code>www/</code></th><td>I siti</td></tr>
    <tr><th scope="row"><code>apache/vhosts/</code></th><td>I virtualhost di Apache</td></tr>
    <tr><th scope="row"><code>dbs/</code></th><td>Un dump <code>.sql</code> per ogni database</td></tr>
  </tbody>
</table>
<p>Come funziona:</p>
<ul>
  <li><strong>Formato</strong>: lo sceglie <code>BACKUP_FORMAT</code> nel <code>.env</code> (<code>zip</code>,
    <code>bz2</code> o <code>7z</code>). L’archivio viene salvato fuori da <code>Lamp</code>, in
    <code>~/_backup/lamp</code>, con data e ora nel nome (<code>lamp_backup_AAAAMMGG_HHMMSS.tar.bz2</code>), e si
    conservano gli ultimi cinque.</li>
  <li><strong>Database</strong>: il dump usa <code>--single-transaction</code>, che dà un dump coerente senza bloccare
    le tabelle InnoDB, quindi non devi fermare i container. Routine, trigger ed eventi sono inclusi. I dump vengono
    scritti in una cartella temporanea e sostituiscono <code>dbs/</code> solo se riescono tutti. Se MariaDB è ferma, lo
    script la avvia per il dump e poi la rispegne.</li>
  <li><strong>Archivio</strong>: viene creato con un nome temporaneo e rinominato solo a lavoro finito, con permessi
    leggibili solo dal proprietario perché i siti possono contenere credenziali. Con 7z e con <code>-snl</code> i link
    simbolici (come <code>public/storage</code> di Laravel) vengono salvati come link.</li>
  <li><strong>Marcatore</strong>: nell’archivio c’è il file <code>dbs/.lamp_backup_info</code>, che permette al restore
    di riconoscere un backup valido.</li>
  <li><strong><code>--solo-db</code></strong>: fa solo il dump dei database; lo usa la ricostruzione di
    <code>lamp_gestione.sh</code>.</li>
</ul>
<p>Salvalo come <code>backup_full.sh</code>:</p>
<pre data-code-preview><code>#!/bin/bash
#
# backup_full.sh - backup dei siti, dei database e dei file di configurazione di Apache
#
#   ./backup_full.sh            dump dei database + archivio
#   ./backup_full.sh --solo-db  solo il dump dei database in Lamp/dbs (usato da lamp_gestione.sh)
#
# L'archivio contiene:
#   www/              i siti
#   apache/vhosts/    i file di configurazione Apache (virtualhost)
#   dbs/              un dump .sql per ogni database
# e viene salvato fuori da Lamp: ~/_backup/lamp/lamp_backup_&lt;AAAAMMGG_HHMMSS&gt;.&lt;estensione&gt;
# Il formato si sceglie con BACKUP_FORMAT nel file .env: zip | bz2 | 7z
#
# Non serve fermare i container: i dump usano --single-transaction.

set -euo pipefail

LAMP_DIR="$HOME/Lamp"
BACKUP_DIR="$HOME/_backup/lamp"
DBS_DIR="$LAMP_DIR/dbs"
ITEMS=(www apache/vhosts dbs)            # percorsi (relativi a Lamp) inclusi nell'archivio
DB_CONTAINER="lamp_mariadb"
DB_USER="root"
DB_PASS="CAMBIA_PASSWORD_DB"
KEEP=5                                   # quanti archivi tenere in BACKUP_DIR
DATE="$(date +%Y%m%d_%H%M%S)"

SOLO_DB=false
if [ "${1:-}" = "--solo-db" ]; then
    SOLO_DB=true
fi

STARTED_DB=false
TMP_ARCHIVE=""

error_exit() {
    echo "ERRORE: $1" &gt;&amp;2
    exit 1
}

db_running() {
    [ "$(docker inspect -f '{{.State.Running}}' "$DB_CONTAINER" 2&gt;/dev/null || true)" = "true" ]
}

wait_db() {
    local i
    for i in $(seq 1 60); do
        if docker exec "$DB_CONTAINER" mariadb -u"$DB_USER" -p"$DB_PASS" -e "SELECT 1" &gt;/dev/null 2&gt;&amp;1; then
            return 0
        fi
        sleep 2
    done
    return 1
}

find_7z() {
    local b
    for b in 7zz 7z 7za; do
        if command -v "$b" &gt;/dev/null 2&gt;&amp;1; then
            echo "$b"
            return 0
        fi
    done
    return 1
}

cleanup() {
    rm -rf "${DBS_DIR}.new"
    [ -n "$TMP_ARCHIVE" ] &amp;&amp; rm -f "$TMP_ARCHIVE"
    if [ "$STARTED_DB" = true ]; then
        echo "-&gt; Rispengo MariaDB (era ferma prima del backup)"
        (cd "$LAMP_DIR" &amp;&amp; docker compose stop mariadb &gt;/dev/null 2&gt;&amp;1) || true
    fi
}
trap cleanup EXIT

[ -d "$LAMP_DIR" ] || error_exit "Cartella $LAMP_DIR non trovata"

# --- Formato dell'archivio (da .env) ---
FORMAT="$(grep -E '^BACKUP_FORMAT=' "$LAMP_DIR/.env" 2&gt;/dev/null | tail -n1 | cut -d= -f2- | tr -d ' \r"'"'" | tr 'A-Z' 'a-z' || true)"
FORMAT="${FORMAT:-bz2}"
case "$FORMAT" in
    bz2) EXT="tar.bz2" ;;
    zip) EXT="zip" ;;
    7z)  EXT="7z" ;;
    *)   error_exit "BACKUP_FORMAT='$FORMAT' non valido nel file .env (valori ammessi: zip, bz2, 7z)" ;;
esac

SEVENZ=""
SNL=""
if [ "$SOLO_DB" = false ]; then
    case "$FORMAT" in
        zip) command -v zip &gt;/dev/null 2&gt;&amp;1 || error_exit "Comando 'zip' non trovato sull'host" ;;
        7z)  SEVENZ="$(find_7z)" || error_exit "7-Zip non trovato sull'host (comando 7zz, 7z o 7za): installalo oppure usa un altro BACKUP_FORMAT"
             # 7-Zip moderno: -snl salva i link simbolici come link (p7zip 16.02 lo fa già e non conosce l'opzione)
             SEVENZ_HELP="$("$SEVENZ" 2&gt;&amp;1 | head -n 3 || true)"
             if [[ "$SEVENZ_HELP" != *p7zip* ]]; then SNL="-snl"; fi ;;
        bz2) command -v bzip2 &gt;/dev/null 2&gt;&amp;1 || error_exit "Comando 'bzip2' non trovato sull'host" ;;
    esac
fi

BACKUP_FILE="$BACKUP_DIR/lamp_backup_${DATE}.${EXT}"

echo "== Backup LAMP: $DATE (formato: $FORMAT) =="

# --- 1. Dump dei database ---
if ! db_running; then
    echo "-&gt; MariaDB non è avviata: la avvio temporaneamente per il dump..."
    (cd "$LAMP_DIR" &amp;&amp; docker compose up -d mariadb) || error_exit "Impossibile avviare MariaDB"
    STARTED_DB=true
fi
wait_db || error_exit "MariaDB non risponde (password errata o avvio non riuscito)"

ALL_DBS="$(docker exec "$DB_CONTAINER" mariadb -u"$DB_USER" -p"$DB_PASS" -N -e "SHOW DATABASES;")" \
    || error_exit "Impossibile leggere l'elenco dei database"
DATABASES="$(printf '%s\n' "$ALL_DBS" | grep -Ev '^(mysql|information_schema|performance_schema|sys|phpmyadmin)$' || true)"

# I dump vengono scritti in una cartella temporanea: dbs/ viene sostituita solo se tutti riescono
rm -rf "${DBS_DIR}.new"
mkdir -p "${DBS_DIR}.new"

COUNT=0
while IFS= read -r DB; do
    [ -z "$DB" ] &amp;&amp; continue
    echo "-&gt; Dump del database '$DB'"
    docker exec "$DB_CONTAINER" mariadb-dump -u"$DB_USER" -p"$DB_PASS" \
        --single-transaction --routines --triggers --events \
        --databases "$DB" &gt; "${DBS_DIR}.new/${DB}.sql" \
        || error_exit "Dump di '$DB' fallito"
    [ -s "${DBS_DIR}.new/${DB}.sql" ] || error_exit "Dump di '$DB' vuoto"
    COUNT=$((COUNT+1))
done &lt;&lt;&lt; "$DATABASES"

# File marcatore: permette a restore_full.sh di riconoscere un backup valido
printf 'lamp backup %s\n' "$DATE" &gt; "${DBS_DIR}.new/.lamp_backup_info"

rm -rf "$DBS_DIR"
mv "${DBS_DIR}.new" "$DBS_DIR"
echo "-&gt; ${COUNT} database salvati in $DBS_DIR"

if [ "$SOLO_DB" = true ]; then
    exit 0
fi

# --- 2. Archivio ---
mkdir -p "$BACKUP_DIR"
for item in "${ITEMS[@]}"; do
    [ -e "$LAMP_DIR/$item" ] || error_exit "Manca $LAMP_DIR/$item"
done

# Il file viene creato con un nome temporaneo e rinominato solo a lavoro finito
TMP_ARCHIVE="$BACKUP_DIR/.tmp_lamp_backup_${DATE}.${EXT}"
echo "-&gt; Creazione archivio: $BACKUP_FILE"

# umask 077: l'archivio può contenere credenziali dei siti (.env, wp-config...), leggibile solo dal proprietario.
# Codice 1 di tar/7z = avviso non fatale (es. file cambiato mentre veniva letto, ambiente acceso).
set +e
case "$FORMAT" in
    bz2) ( umask 077; tar -cjf "$TMP_ARCHIVE" -C "$LAMP_DIR" "${ITEMS[@]}" ) ;;
    zip) ( umask 077; cd "$LAMP_DIR" &amp;&amp; zip -qry "$TMP_ARCHIVE" "${ITEMS[@]}" ) ;;
    7z)  ( umask 077; cd "$LAMP_DIR" &amp;&amp; "$SEVENZ" a -bso0 -bsp0 $SNL "$TMP_ARCHIVE" "${ITEMS[@]}" ) ;;
esac
RC=$?
set -e
if [ "$RC" -gt 1 ] || { [ "$RC" -eq 1 ] &amp;&amp; [ "$FORMAT" = "zip" ]; }; then
    error_exit "Creazione dell'archivio fallita (codice $RC)"
fi
if [ "$RC" -eq 1 ]; then
    echo "[ATTENZIONE] Avviso non fatale: alcuni file sono cambiati o non erano leggibili durante la lettura (ambiente acceso)."
fi
mv "$TMP_ARCHIVE" "$BACKUP_FILE"
TMP_ARCHIVE=""
echo "-&gt; Backup creato: $BACKUP_FILE ($(du -h "$BACKUP_FILE" | cut -f1))"

# --- 3. Rotazione: tengo gli ultimi $KEEP archivi ---
mapfile -t OLD &lt; &lt;(ls -1t "$BACKUP_DIR"/lamp_backup_*.tar.bz2 "$BACKUP_DIR"/lamp_backup_*.zip "$BACKUP_DIR"/lamp_backup_*.7z 2&gt;/dev/null | tail -n +$((KEEP+1)) || true)
for f in "${OLD[@]}"; do
    if [ -n "$f" ]; then
        rm -f "$f"
        echo "-&gt; Rimosso vecchio backup: $(basename "$f")"
    fi
done

echo "== Backup completato =="
exit 0</code></pre>

<h3>restore_full.sh: ripristino di siti, database e virtualhost</h3>
<p>Lo script chiede il percorso assoluto dell’archivio (<code>.tar.bz2</code>, <code>.zip</code> o <code>.7z</code>,
  riconosciuto dall’estensione), controlla che sia un backup valido cercando il file marcatore e chiede di scrivere
  <code>SI</code>. Poi:</p>
<ol>
  <li>avvia i container, se non lo sono già (la prima volta costruisce l’immagine);</li>
  <li>estrae il backup in una cartella temporanea: se l’estrazione fallisce, non è stato cancellato nulla;</li>
  <li>svuota <code>www/</code>, <code>apache/vhosts/</code> e <code>dbs/</code> e ci mette il contenuto del backup;</li>
  <li>elimina i database esistenti e importa i dump;</li>
  <li>ricarica Apache.</li>
</ol>
<p>Le cartelle <code>www</code> e <code>apache/vhosts</code> sono montate nei container, quindi lo script ne sostituisce
  il <em>contenuto</em> e non le cartelle stesse: altrimenti il container continuerebbe a vedere quelle cancellate. Il
  resto di <code>Lamp</code> non viene toccato. Con il 7z l’opzione <code>-snld</code> permette di ripristinare i link
  simbolici relativi dei progetti Laravel. Salvalo come <code>restore_full.sh</code>:</p>
<pre data-code-preview><code>#!/bin/bash
#
# restore_full.sh - ripristina un backup di backup_full.sh: siti, database e file di configurazione di Apache
#
# Formati accettati (dall'estensione): .tar.bz2  .zip  .7z
#
# ATTENZIONE: prima del ripristino viene cancellato, senza salvare nulla,
#   - tutto il contenuto di Lamp/www (i siti)
#   - tutto il contenuto di Lamp/apache/vhosts (configurazione Apache)
#   - tutti i database
# Il resto di Lamp (.env, docker-compose.yml, script, log, ecc.) non viene toccato.

set -euo pipefail

LAMP_DIR="$HOME/Lamp"
DB_CONTAINER="lamp_mariadb"
APACHE_CONTAINER="lamp_apache"
DB_USER="root"
DB_PASS="CAMBIA_PASSWORD_DB"
MARKER="dbs/.lamp_backup_info"

error_exit() {
    echo "ERRORE: $1" &gt;&amp;2
    exit 1
}

wait_db() {
    local i
    for i in $(seq 1 60); do
        if docker exec "$DB_CONTAINER" mariadb -u"$DB_USER" -p"$DB_PASS" -e "SELECT 1" &gt;/dev/null 2&gt;&amp;1; then
            return 0
        fi
        sleep 2
    done
    return 1
}

find_7z() {
    local b
    for b in 7zz 7z 7za; do
        if command -v "$b" &gt;/dev/null 2&gt;&amp;1; then
            echo "$b"
            return 0
        fi
    done
    return 1
}

# Svuota una cartella (ma non la cartella stessa); se servono i permessi di root usa sudo
empty_dir() {
    mkdir -p "$1"
    if ! find "$1" -mindepth 1 -delete 2&gt;/dev/null; then
        echo "   Alcuni file in $1 non sono cancellabili con il tuo utente (creati da root): uso sudo."
        sudo find "$1" -mindepth 1 -delete || error_exit "Impossibile svuotare $1"
    fi
}

[ -f "$LAMP_DIR/docker-compose.yml" ] || error_exit "$LAMP_DIR/docker-compose.yml non trovato"

# --- 1. File di backup ---
read -r -p "Percorso assoluto del file di backup (.tar.bz2, .zip, .7z): " ARCHIVE
case "$ARCHIVE" in
    /*) ;;
    *) error_exit "Il percorso deve essere assoluto (inizia con /)" ;;
esac
[ -f "$ARCHIVE" ] || error_exit "File non trovato: $ARCHIVE"

SEVENZ=""
SNLD=""
echo "-&gt; Verifico il backup..."
case "$ARCHIVE" in
    *.tar.bz2)
        command -v bzip2 &gt;/dev/null 2&gt;&amp;1 || error_exit "Comando 'bzip2' non trovato sull'host"
        tar -tf "$ARCHIVE" 2&gt;/dev/null | grep -x "$MARKER" &gt;/dev/null || VALID=no ;;
    *.zip)
        command -v unzip &gt;/dev/null 2&gt;&amp;1 || error_exit "Comando 'unzip' non trovato sull'host"
        unzip -Z1 "$ARCHIVE" 2&gt;/dev/null | grep -x "$MARKER" &gt;/dev/null || VALID=no ;;
    *.7z)
        SEVENZ="$(find_7z)" || error_exit "7-Zip non trovato sull'host (comando 7zz, 7z o 7za)"
        # 7-Zip moderno: -snld accetta i link simbolici relativi (es. public/storage di Laravel).
        # p7zip 16.02 li ripristina già e non conosce l'opzione.
        SEVENZ_HELP="$("$SEVENZ" 2&gt;&amp;1 | head -n 3 || true)"
        if [[ "$SEVENZ_HELP" != *p7zip* ]]; then SNLD="-snld"; fi
        "$SEVENZ" l -slt "$ARCHIVE" 2&gt;/dev/null | grep -x "Path = $MARKER" &gt;/dev/null || VALID=no ;;
    *) error_exit "Formato non supportato (ammessi: .tar.bz2, .zip, .7z)" ;;
esac
if [ "${VALID:-yes}" = "no" ]; then
    error_exit "Non è un backup valido di backup_full.sh (manca $MARKER o l'archivio è corrotto)"
fi
echo "   Backup valido."

# --- 2. Conferma ---
echo ""
echo "ATTENZIONE: verranno CANCELLATI, SENZA salvare nulla:"
echo "  - tutti i siti in $LAMP_DIR/www"
echo "  - la configurazione Apache in $LAMP_DIR/apache/vhosts"
echo "  - tutti i database"
echo "e sostituiti con il contenuto di:"
echo "  $ARCHIVE"
read -r -p "Scrivere SI per continuare: " CONFERMA
[ "$CONFERMA" = "SI" ] || { echo "Operazione annullata."; exit 0; }

# --- 3. Container avviati (servono per i database) ---
cd "$LAMP_DIR"
mkdir -p logs
echo "-&gt; Avvio i container se non lo sono già (la prima volta costruisce l'immagine)..."
docker compose up -d || error_exit "Avvio dei container fallito"
echo "-&gt; Attendo MariaDB..."
wait_db || error_exit "MariaDB non risponde"

# --- 4. Estrazione in una cartella di appoggio (se fallisce non è stato cancellato nulla) ---
STAGE="$(mktemp -d "$LAMP_DIR/.restore.XXXXXX")"
trap 'rm -rf "$STAGE"' EXIT

echo "-&gt; Estraggo il backup..."
case "$ARCHIVE" in
    *.tar.bz2) tar -xf "$ARCHIVE" -C "$STAGE" || error_exit "Estrazione fallita (nulla è stato cancellato)" ;;
    *.zip)     unzip -q -o "$ARCHIVE" -d "$STAGE" || error_exit "Estrazione fallita (nulla è stato cancellato)" ;;
    *.7z)      "$SEVENZ" x -y -bso0 -bsp0 $SNLD -o"$STAGE" "$ARCHIVE" || error_exit "Estrazione fallita (nulla è stato cancellato)" ;;
esac
for d in www apache/vhosts dbs; do
    [ -d "$STAGE/$d" ] || error_exit "Nel backup manca la cartella $d (nulla è stato cancellato)"
done

# --- 5. Cancello siti, configurazione Apache e dump, poi metto al loro posto il contenuto del backup ---
# Si sostituisce il CONTENUTO delle cartelle, non le cartelle: www e apache/vhosts sono montate nei container.
echo "-&gt; Sostituisco siti, configurazione Apache e dump..."
for d in www apache/vhosts dbs; do
    empty_dir "$LAMP_DIR/$d"
    find "$STAGE/$d" -mindepth 1 -maxdepth 1 -exec mv -t "$LAMP_DIR/$d" {} + 2&gt;/dev/null || true
done

# --- 6. Database: elimino quelli esistenti e importo i dump ---
ALL_DBS="$(docker exec "$DB_CONTAINER" mariadb -u"$DB_USER" -p"$DB_PASS" -N -e "SHOW DATABASES;")" \
    || error_exit "Impossibile leggere l'elenco dei database"
DATABASES="$(printf '%s\n' "$ALL_DBS" | grep -Ev '^(mysql|information_schema|performance_schema|sys|phpmyadmin)$' || true)"
while IFS= read -r DB; do
    [ -z "$DB" ] &amp;&amp; continue
    echo "   drop del database '$DB'"
    docker exec "$DB_CONTAINER" mariadb -u"$DB_USER" -p"$DB_PASS" -e "DROP DATABASE \`$DB\`;" \
        || error_exit "Drop del database '$DB' fallito"
done &lt;&lt;&lt; "$DATABASES"

shopt -s nullglob
COUNT=0
for f in "$LAMP_DIR"/dbs/*.sql; do
    echo "-&gt; Import di $(basename "$f")"
    docker exec -i "$DB_CONTAINER" mariadb -u"$DB_USER" -p"$DB_PASS" &lt; "$f" \
        || error_exit "Import di $(basename "$f") fallito"
    COUNT=$((COUNT+1))
done
echo "-&gt; ${COUNT} database ripristinati"

# --- 7. Apache rilegge i virtualhost ---
docker exec "$APACHE_CONTAINER" apache2ctl graceful &gt;/dev/null 2&gt;&amp;1 \
    &amp;&amp; echo "-&gt; Apache ricaricato" \
    || echo "[ATTENZIONE] Reload di Apache non riuscito: prova 'docker compose restart apache'"

echo "== Restore completato =="
exit 0</code></pre>

<h2>Passo 9: primo avvio e verifica</h2>
<p>Con tutti i file al loro posto, avvia l’ambiente. La prima volta costruisce l’immagine e può richiedere qualche
  minuto:</p>
<pre><code>cd ~/Lamp
./lamp_gestione.sh      # scegli 1 (Avvia i container)
docker compose ps</code></pre>
<p>Poi controlla cosa c’è davvero nell’immagine:</p>
<pre><code>docker exec lamp_apache php -v
docker exec lamp_apache php -m
docker exec lamp_apache composer --version
docker exec lamp_apache sass --version
docker exec lamp_apache node -v
docker exec lamp_mariadb mariadb --version</code></pre>
<p>phpMyAdmin risponde su <code>http://localhost:8000</code> e il sito di default su <code>http://localhost:8001</code>.
  Per il database l’utente è <code>root</code>, con la password che hai scelto, e dai container l’host è
  <code>mariadb</code>. Crea il primo sito con <code>./lamp_gestione.sh</code> e l’opzione 4: aprirai l’indirizzo che lo
  script stampa alla fine (per esempio <code>http://miosito.local:8001</code>).</p>

<h2>Lavorare dentro il container</h2>
<p>Entra sempre come <code>www-data</code>, altrimenti i file creati in <code>www/</code> appartengono a root:</p>
<pre><code>docker exec -it -u www-data lamp_apache bash

docker exec -u www-data -w /var/www/html/miosito lamp_apache composer install
docker exec -u www-data -w /var/www/html/miosito lamp_apache npm install</code></pre>
<p>Nella shell interattiva nvm è disponibile (<code>nvm ls</code>, <code>nvm install 22</code>,
  <code>nvm use 22</code>). I log dei siti sono nella cartella <code>~/Lamp/logs</code>. Non vengono ruotati: ogni tanto
  cancellali e lancia <code>docker exec lamp_apache apache2ctl graceful</code> perché Apache li ricrei. Per un progetto
  Laravel modifica <code>DocumentRoot</code> e <code>Directory</code> nel conf del sito, aggiungendo
  <code>/public</code>.</p>

<h2>Problemi incontrati e soluzioni</h2>
<table>
  <caption>Trappole più comuni</caption>
  <thead>
    <tr><th scope="col">Problema</th><th scope="col">Causa</th><th scope="col">Soluzione</th></tr>
  </thead>
  <tbody>
    <tr><th scope="row">Build interrotta con <code>cp: cannot stat 'modules/*'</code></th><td>RAM esaurita compilando
      estensioni pesanti in parallelo</td><td>Un <code>RUN</code> per estensione, con <code>-j1</code></td></tr>
    <tr><th scope="row"><code>docker-php-ext-install opcache</code> dà errore</th><td>Dalla 8.5 OPcache è nel
      core</td><td>Non installarlo, configuralo nel <code>php.ini</code></td></tr>
    <tr><th scope="row">File in <code>www/</code> di proprietà di root</th><td><code>docker exec</code> lanciato come
      root</td><td><code>-u www-data</code> e allineamento UID/GID nell’entrypoint</td></tr>
    <tr><th scope="row">Log persi a ogni ricreazione</th><td>File di log dentro il container</td><td>Cartella
      <code>logs/</code> montata dall’host</td></tr>
    <tr><th scope="row">Errori PHP non visibili</th><td>Configurazione “da produzione”</td><td><code>E_ALL</code>,
      <code>display_errors</code> e <code>log_errors</code> attivi</td></tr>
    <tr><th scope="row">Restore con 7z rifiuta il link <code>public/storage</code> di Laravel</th><td>7-Zip considera
      “pericolosi” i link simbolici relativi</td><td>Opzioni <code>-snl</code> in backup e <code>-snld</code> in restore
      (7-Zip moderno)</td></tr>
    <tr><th scope="row">Siti cancellati e restore fallito a metà</th><td>Cancellazione prima
      dell’estrazione</td><td>Estrarre prima in una cartella temporanea</td></tr>
  </tbody>
</table>
<details>
  <summary>SELinux e cartelle montate</summary>
  <p>Sulle mie macchine di test SELinux non è attivo. Se sulle tue lo è e vedi errori di permessi sulle cartelle
    montate, prova ad aggiungere il suffisso <code>:z</code> ai volumi in <code>docker-compose.yml</code> (per esempio
    <code>./www:/var/www/html:z</code>).</p>
</details>

<h2>Sicurezza</h2>
<p>Questo ambiente è per lo sviluppo locale e non per la produzione:</p>
<ul>
  <li>mostra tutti gli errori a video, quindi non esporlo su Internet;</li>
  <li>la password di MariaDB è scritta in chiaro in Compose e negli script: va bene in locale, non su una rete non
    fidata;</li>
  <li>le porte sono aperte alla LAN: per limitarle alla macchina locale usa le righe <code>127.0.0.1</code> già pronte
    (e commentate) in <code>docker-compose.yml</code>;</li>
  <li>il file <code>apache/env.list</code> contiene le variabili d’ambiente dei siti (chiavi API e simili): non
    condividerlo e non committarlo. Gli archivi di backup sono leggibili solo dal proprietario proprio per questo
    motivo.</li>
</ul>

<h2>Allegati</h2>
<p>
  <a class="button" href="../../assets/00006/Lamp.zip" download>
    <span class="icon icon-download" aria-hidden="true"></span>
    Scarica Lamp.zip
  </a>
</p>


<h2>Conclusione</h2>
<p>Con una cartella, un <code>.env</code> e tre script ottieni un ambiente che si avvia con un comando, si aggiorna da
  zero senza rischi e si porta su un’altra macchina: basta ricreare i file di questo articolo, installare Docker e
  lanciare il restore. Il resto, dalla versione di PHP al formato dei backup, si cambia modificando una riga nel
  <code>.env</code>.</p>