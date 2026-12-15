<p>
  In questo articolo ricostruisco passo per passo un ambiente LAMP (Apache, PHP, MariaDB) basato su Docker, pensato
  per lo sviluppo locale e per ospitare più siti, WordPress compreso. Tutto sta in una sola cartella e i parametri
  principali si cambiano da un unico file <code>.env</code>. L’ho provato su Debian 13 e AlmaLinux 10.3.
</p>

<h2>Obiettivi e requisiti</h2>
<ul>
  <li>Un container Apache con PHP e gli strumenti di sviluppo (Composer, Git, Node.js, Dart Sass).</li>
  <li>MariaDB con i dati su un volume Docker e phpMyAdmin per gestirlo.</li>
  <li>Più siti, ciascuno con il proprio virtual host e i propri log, salvati sull’host.</li>
  <li>Porte, versione di PHP e password configurabili dal file <code>.env</code>.</li>
  <li>Siti WordPress senza errori nella verifica REST API di Site Health.</li>
</ul>
<p>
  Servono Docker Engine con il plugin Compose (il comando <code>docker compose</code>), un utente che possa
  usare Docker e l’accesso a internet per la prima build dell’immagine.
</p>

<h2>Struttura della cartella</h2>
<p>Questa è la disposizione dei file. Nelle sezioni seguenti trovi il contenuto di ciascuno.</p>
<pre data-code-preview><code>Lamp/
├── .env
├── docker-compose.yml
├── lib.sh
├── lamp_gestione.sh
├── backup_full.sh
├── restore_full.sh
├── apache/
│   ├── Dockerfile
│   ├── entrypoint.sh
│   ├── env.list
│   ├── php.ini-custom
│   └── vhosts/
│       ├── 000-default.conf
│       └── utenti.conf
├── www/
│   ├── info.php
│   └── utenti/
│       └── index.html
└── logs/</code></pre>

<h2>Il file .env</h2>
<p>
  È l’unico punto in cui si definiscono porte, versione di PHP e credenziali. Lo leggono sia
  <code>docker compose</code> sia gli script. Il formato è <code>CHIAVE=valore</code>, senza spazi attorno
  al segno uguale e senza sezioni <code>[nome]</code>, che Compose non accetta. Nei valori evita i caratteri
  <code>$</code> e <code>#</code>, con l’unica eccezione di <code>$HOME</code> all’inizio di
  <code>PATH_BACKUP</code>.
</p>
<p>
  I backup finiscono tutti sotto <code>PATH_BACKUP</code>, che di default è <code>$HOME/_backup</code>. Le cartelle
  dei backup specifici (<code>DB_PATH_BACKUP</code>, <code>WWW_PATH_BACKUP</code>, <code>WP_PATH_BACKUP</code>),
  se lasciate vuote, sono sottocartelle di quella radice: <code>dbs</code>, <code>www</code> e
  <code>wordpress</code>.
</p>
<p>
  La password del database qui è un segnaposto: sostituiscila con una tua. Vale al primo avvio, cioè quando
  il volume del database viene creato.
</p>
<pre data-code-preview><code># =====================================================================
# Configurazione dell'ambiente LAMP. Unico punto in cui si definiscono
# credenziali e parametri: li leggono docker compose e tutti gli script.
# Formato: CHIAVE=valore (senza spazi attorno al "="). I commenti iniziano con "#".
# NON usare sezioni [nome] né commenti ";" : docker compose non le accetta.
# Nei valori evitare $ e # (e spazi senza virgolette); unica eccezione: $HOME all'inizio di PATH_BACKUP.
# =====================================================================

# ---- Utente dell'host (per i permessi dei file creati dai container) ----
USER_UID=1000
USER_GID=1000

# ---- PHP ----
PHP_VERSION=8.6

# ---- Porte ----
# APACHE_PORT: porta di Apache, uguale sull'host e dentro il container (serve perché i siti
# riescano a chiamare il proprio URL, es. Site Health di WordPress). Dopo averla cambiata:
# docker compose up -d --build
APACHE_PORT=8001
PHPMYADMIN_PORT=8000

# ---- [mariadb] ----
# DB_USER: l'amministratore creato da MariaDB è sempre "root".
# DB_PORT: porta di MariaDB nella rete Docker (usata da phpMyAdmin e dai siti WordPress).
# DB_PASSWORD: obbligatoria; vale al primo avvio, cioè quando il volume del database viene creato.
#   Per cambiarla dopo: ./backup_full.sh, modificare DB_PASSWORD, docker compose down -v,
#   ./lamp_gestione.sh opzione 1, poi ./restore_full.sh.
DB_PORT=3306
DB_USER=root
DB_PASSWORD=CAMBIA_QUESTA_PASSWORD

# ---- [backup] ----
# PATH_BACKUP: cartella radice di tutti i backup; percorso ASSOLUTO (all'inizio si può usare $HOME).
# Se non esiste viene creata. Predefinito: $HOME/_backup. Le cartelle dei backup specifici qui sotto,
# se lasciate vuote, sono sottocartelle di questa.
PATH_BACKUP=$HOME/_backup
# DB_PATH_BACKUP: percorso ASSOLUTO della cartella dei backup di tutti i database (lamp_gestione.sh,
# opzione 9); se non esiste viene creata. Ogni backup crea al suo interno una cartella con data e ora.
# Se vuoto: &lt;PATH_BACKUP&gt;/dbs
DB_PATH_BACKUP=
# WWW_PATH_BACKUP: percorso ASSOLUTO della cartella dei backup di www e dei file conf di Apache
# (lamp_gestione.sh, opzione 11); se non esiste viene creata. Ogni backup crea al suo interno una
# cartella con data e ora. Se vuoto: &lt;PATH_BACKUP&gt;/www
WWW_PATH_BACKUP=
# Formato degli archivi: zip | bz2 | 7z
BACKUP_FORMAT=bz2

# ---- [wordpress] ----
# Valori proposti quando si crea una nuova istanza WordPress.
# WP_VERSION: latest oppure un numero di versione (es. 6.8.3)
WP_VERSION=latest
WP_LANGUAGE=en_US
# WP_CONSTANTS: NOME=valore|NOME=valore, scritte in wp-config.php dopo la definizione di WP_DEBUG
WP_CONSTANTS=WP_POST_REVISIONS=5|WP_AUTO_UPDATE_CORE=false|ALLOW_UNFILTERED_UPLOADS=true
# WP_PATH_BACKUP: percorso ASSOLUTO della cartella dei backup WordPress; se non esiste viene creata.
# Se vuoto: &lt;PATH_BACKUP&gt;/wordpress
WP_PATH_BACKUP=</code></pre>

<h2>docker-compose.yml</h2>
<p>Il file definisce tre servizi sulla stessa rete Docker. Alcuni punti da notare:</p>
<ul>
  <li>
    <code>apache</code> viene costruito dalla cartella <code>apache/</code>. La versione di PHP arriva da
    <code>PHP_VERSION</code> del <code>.env</code>.
  </li>
  <li>
    La cartella <code>apache/vhosts</code> è montata su <code>/etc/apache2/sites-enabled</code>: ogni file
    <code>.conf</code> che aggiungi diventa un sito.
  </li>
  <li>
    La cartella <code>logs</code> contiene i log di Apache e di PHP e resta sull’host anche se cancelli i
    container.
  </li>
  <li>
    La porta di Apache è la stessa fuori e dentro il container (<code>8001:8001</code>). Il motivo è nella
    sezione su WordPress, più sotto.
  </li>
  <li>
    La rete di <code>apache</code> è scritta come <code>lamp_network: {}</code>: serve a poterla estendere con un
    file <code>docker-compose.override.yml</code> che aggiunge gli alias dei domini.
  </li>
  <li>
    <code>${DB_PASSWORD:?...}</code> fa fermare Compose con un messaggio se la password non è impostata.
  </li>
  <li>La rotazione dei log dei container è limitata a tre file da 10 MB.</li>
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
      # Apache nel container ascolta sulla stessa porta pubblicata sull'host
      APACHE_PORT: ${APACHE_PORT:-8001}
    ports:
      # Raggiungibile da tutta la LAN (comportamento attivo)
      - "${APACHE_PORT:-8001}:${APACHE_PORT:-8001}"
      # Solo dalla macchina locale: commenta la riga sopra e scommenta questa
      # - "127.0.0.1:${APACHE_PORT:-8001}:${APACHE_PORT:-8001}"
    volumes:
      - ./www:/var/www/html
      - ./apache/vhosts:/etc/apache2/sites-enabled
      # Log di Apache e PHP (uno per sito) salvati sull'host, restano anche se i container vengono cancellati
      - ./logs:/var/log/apache2
    depends_on:
      - mariadb
    # Gli alias dei domini dei siti stanno in docker-compose.override.yml (generato dagli script)
    networks:
      lamp_network: {}
    logging: *default-logging

  mariadb:
    image: mariadb:latest
    container_name: lamp_mariadb
    restart: unless-stopped
    environment:
      MARIADB_ROOT_PASSWORD: ${DB_PASSWORD:?Imposta DB_PASSWORD nel file .env}
    # Porta di MariaDB nella rete Docker (DB_PORT nel file .env)
    command: --port=${DB_PORT:-3306}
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
      PMA_PORT: ${DB_PORT:-3306}
      UPLOAD_LIMIT: 128M
    ports:
      # Raggiungibile da tutta la LAN (comportamento attivo)
      - "${PHPMYADMIN_PORT:-8000}:80"
      # Solo dalla macchina locale: commenta la riga sopra e scommenta questa
      # - "127.0.0.1:${PHPMYADMIN_PORT:-8000}:80"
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

<h2>Il Dockerfile di Apache</h2>
<p>
  Parte dall’immagine ufficiale <code>php:&lt;versione&gt;-apache</code>, quindi la versione scelta in
  <code>PHP_VERSION</code> deve esistere tra le immagini disponibili. Poi:
</p>
<ul>
  <li>installa le librerie di sistema e <code>mariadb-client</code>, per avere i comandi <code>mariadb</code> e
    <code>mariadb-dump</code> dentro il container;</li>
  <li>compila le estensioni PHP una alla volta (<code>-j1</code>), perché compilarne molte insieme può esaurire la
    RAM;</li>
  <li>installa Imagick solo se <code>pecl</code> è disponibile nell’immagine;</li>
  <li>aggiunge Composer, Dart Sass e Node.js LTS tramite nvm;</li>
  <li>abilita i moduli Apache <code>rewrite</code>, <code>headers</code> e <code>expires</code>, necessari per i
    permalink di WordPress;</li>
  <li>fa ascoltare Apache sulla porta presa dalla variabile <code>APACHE_PORT</code>;</li>
  <li>copia il <code>php.ini</code> personalizzato e l’entrypoint.</li>
</ul>
<p>
  La riga con <code>sed</code> modifica <code>ports.conf</code>; il comando <code>grep -qx</code> subito dopo fa
  fallire la build se la modifica non è stata applicata.
</p>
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

# --- Porta di Apache = APACHE_PORT (la stessa pubblicata sull'host, vedi docker-compose.yml) ---
# Il valore arriva dall'ambiente del container; i virtualhost usano &lt;VirtualHost *:${APACHE_PORT}&gt;.
ENV APACHE_PORT=80
RUN sed -i 's/^Listen 80$/Listen ${APACHE_PORT}/' /etc/apache2/ports.conf \
    &amp;&amp; grep -qx 'Listen ${APACHE_PORT}' /etc/apache2/ports.conf

# --- php.ini ottimizzato per WordPress / CMS moderni ---
COPY php.ini-custom /usr/local/etc/php/conf.d/zz-custom.ini

# --- Entrypoint per allineare UID/GID di www-data a quelli dell'host ---
COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

WORKDIR /var/www/html

ENTRYPOINT ["entrypoint.sh"]
CMD ["apache2-foreground"]</code></pre>

<h2>entrypoint.sh: permessi dei file</h2>
<p>
  I file in <code>www/</code> appartengono al tuo utente sull’host, mentre Apache gira come <code>www-data</code>.
  L’entrypoint allinea UID e GID di <code>www-data</code> ai valori <code>USER_UID</code> e <code>USER_GID</code>
  del <code>.env</code>, così da evitare problemi di scrittura. Per conoscerli: <code>id -u</code> e
  <code>id -g</code>.
</p>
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

<h2>php.ini-custom</h2>
<p>
  Limiti adatti a WordPress e ai CMS moderni, OPcache con ricontrollo dei file a ogni richiesta e tutti gli errori
  visibili. È una configurazione da sviluppo: non usarla in produzione.
</p>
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

<h2>env.list: variabili per le applicazioni</h2>
<p>
  Il file viene passato al container come ambiente. È un posto comodo per le chiavi dei servizi esterni usati dai
  tuoi progetti: qui sono lasciate vuote.
</p>
<pre><code>RECAPTCHA_KEY_SITEPHPLOCAL=
RECAPTCHA_SECRET_SITEPHPLOCAL=
STRIPE_SECRET_KEY=
STRIPE_PUB_KEY=
PAYPAL_CLIENT_ID=
PAYPAL_CLIENT_SECRET=</code></pre>

<h2>Virtual host e pagine di prova</h2>
<p>
  Ogni sito ha un file in <code>apache/vhosts/</code>. Il virtual host ascolta su
  <code>*:${APACHE_PORT}</code>: la variabile viene espansa da Apache e coincide con la porta di
  <code>ports.conf</code>. Ogni sito scrive su due log dedicati in <code>logs/</code>.
</p>
<p>
  Il file <code>000-default.conf</code> risponde a <code>localhost</code> e serve la radice di <code>www/</code>
  con l’elenco delle cartelle attivo.
</p>
<pre data-code-preview><code>&lt;VirtualHost *:${APACHE_PORT}&gt;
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
<p>Il sito di esempio <code>utenti.local</code> usa la cartella <code>www/utenti</code>.</p>
<pre data-code-preview><code>&lt;VirtualHost *:${APACHE_PORT}&gt;
    ServerName utenti.local
    DocumentRoot /var/www/html/utenti
    &lt;Directory /var/www/html/utenti&gt;
        DirectoryIndex index.php index.html
        Options FollowSymLinks
        AllowOverride All
        Require all granted
    &lt;/Directory&gt;

    # Log di questo sito: cartella logs/ dell'host (un file di errori e uno di accessi per sito)
    ErrorLog ${APACHE_LOG_DIR}/utenti-error.log
    CustomLog ${APACHE_LOG_DIR}/utenti-access.log combined
&lt;/VirtualHost&gt;</code></pre>
<p>Le pagine di prova sono minime. Questa mostra la configurazione di PHP (<code>www/info.php</code>):</p>
<pre><code>&lt;?php phpinfo(); ?&gt;</code></pre>
<p>E questa è la pagina del sito di esempio (<code>www/utenti/index.html</code>):</p>
<pre><code>ciao sono utenti</code></pre>

<h2>Primo avvio</h2>
<p>Dalla cartella dell’ambiente costruisci l’immagine e avvia i container. La prima build richiede qualche minuto.</p>
<pre><code>cd Lamp
docker compose up -d --build
docker compose ps</code></pre>
<p>
  Poi aggiungi il dominio del sito di esempio al file hosts della macchina da cui navighi:
</p>
<pre><code>echo "127.0.0.1 utenti.local" | sudo tee -a /etc/hosts</code></pre>
<p>Gli indirizzi per provare l’ambiente, con le porte di default:</p>
<ul>
  <li><code>http://utenti.local:8001</code>: il sito di esempio;</li>
  <li><code>http://localhost:8001/info.php</code>: la configurazione di PHP;</li>
  <li><code>http://localhost:8000</code>: phpMyAdmin.</li>
</ul>

<h2>Applicare le modifiche ai file di configurazione</h2>
<p>
  Il <code>php.ini-custom</code> e il <code>Dockerfile</code> sono copiati dentro l’immagine al momento della build:
  fermare e riavviare i container non basta, perché riusano la stessa immagine. Dopo ogni modifica a questi file, a
  <code>docker-compose.yml</code> o al <code>.env</code> si usa la voce 5 del menu, che equivale a questo comando:
</p>
<pre><code>docker compose up -d --build</code></pre>
<p>
  Il comando usa la cache di build, ricostruisce solo Apache se serve e ricrea solo i container la cui
  configurazione è cambiata. Non tocca il volume del database né le cartelle <code>www/</code> e
  <code>logs/</code>. Per verificare un valore di PHP:
</p>
<pre><code>docker exec lamp_apache php -i | grep -E "upload_max_filesize|post_max_size"</code></pre>

<h2>Il problema di WordPress: errore REST API in Site Health</h2>
<p>
  Con un sito WordPress su questo ambiente, il pannello Site Health può segnalare un errore sulla REST API.
  Il controllo è una richiesta HTTP che PHP fa, dall’interno del container, all’URL del sito
  (per esempio <code>http://miosito.local:8001/wp-json/</code>). Perché funzioni devono valere due condizioni:
</p>
<ol>
  <li>
    <strong>La porta deve essere la stessa dentro e fuori.</strong> Con la mappatura <code>8001:80</code> il
    browser usa la 8001, ma nel container Apache ascolta sulla 80 e la richiesta verso <code>:8001</code> viene
    rifiutata. Per questo Apache ascolta su <code>APACHE_PORT</code> e la mappatura è
    <code>8001:8001</code>.
  </li>
  <li>
    <strong>Il dominio deve essere risolvibile dentro il container.</strong> Il file hosts dell’host non vale per i
    container. Si risolve con un alias di rete sul servizio <code>apache</code>: per ogni sito va aggiunto il
    suo dominio.
  </li>
</ol>
<p>
  Gli alias si scrivono in <code>docker-compose.override.yml</code>, che Compose legge in automatico insieme al file
  principale. Con due siti il file è fatto così:
</p>
<pre><code>services:
  apache:
    networks:
      lamp_network:
        aliases:
          - utenti.local
          - miosito.local</code></pre>
<p>
  Dopo ogni modifica degli alias il container va ricreato, con <code>docker compose up -d apache</code>. Per
  verificare che il dominio sia raggiungibile da dentro:
</p>
<pre><code>docker exec lamp_apache curl -I http://miosito.local:8001</code></pre>
<p>
  Se hai virtual host creati con la vecchia porta, cambia <code>*:80</code> in <code>*:${APACHE_PORT}</code>:
</p>
<pre><code>sed -i 's/&lt;VirtualHost \*:80&gt;/&lt;VirtualHost *:${APACHE_PORT}&gt;/' apache/vhosts/*.conf</code></pre>

<h2>lib.sh: funzioni condivise</h2>
<p>
  Gli script di gestione e di backup caricano la libreria <code>lib.sh</code> con <code>source</code>. Prima
  ricavano da soli la cartella dell’ambiente dalla posizione dello script (variabile <code>LAMP_DIR</code>), quindi
  la cartella può chiamarsi come vuoi e stare ovunque. La libreria contiene:
</p>
<ul>
  <li>
    la lettura dei valori dal <code>.env</code> senza eseguirlo (<code>env_get</code>) e il controllo che il file
    esista (<code>require_env</code>);
  </li>
  <li>i percorsi delle cartelle dei backup, con l’espansione di <code>$HOME</code> all’inizio del percorso;</li>
  <li>le funzioni per creare ed estrarre archivi in formato zip, tar.bz2 o 7z, secondo <code>BACKUP_FORMAT</code>;</li>
  <li>i comandi per interrogare MariaDB nel container;</li>
  <li>
    <code>apache_sync_aliases</code>, che legge il <code>ServerName</code> di ogni virtual host, rigenera il file
    <code>docker-compose.override.yml</code> e ricrea Apache solo se gli alias sono cambiati;
  </li>
  <li><code>vhosts_normalize_port</code>, che aggiorna i vecchi virtual host con <code>*:80</code>.</li>
</ul>
<pre data-code-preview><code>#!/bin/bash
#
# lib.sh - funzioni condivise da lamp_gestione.sh, backup_full.sh e restore_full.sh
#
# Non si lancia direttamente: gli script la caricano con "source".
# Prima di caricarla va definita la variabile LAMP_DIR (la cartella dell'ambiente).

DB_CONTAINER="lamp_mariadb"
APACHE_CONTAINER="lamp_apache"

# =============================================================
# Lettura del file .env (formato CHIAVE=valore)
# =============================================================

# env_get CHIAVE [DEFAULT]  -&gt;  valore della chiave (o DEFAULT se manca o è vuota).
# Non si usa "source .env": si legge solo la chiave richiesta, senza eseguire nulla.
env_get() {
    local line v
    line="$(grep -E "^[[:space:]]*$1[[:space:]]*=" "$LAMP_DIR/.env" 2&gt;/dev/null | tail -n1 || true)"
    v="${line#*=}"
    v="${v%$'\r'}"
    v="${v#"${v%%[![:space:]]*}"}"                   # toglie gli spazi iniziali
    case "$v" in
        \"*\") v="${v#\"}"; v="${v%\"}" ;;           # "valore"
        \'*\') v="${v#\'}"; v="${v%\'}" ;;           # 'valore'
        *)     v="${v%%[[:space:]]#*}"               # toglie un eventuale commento " # ..."
               v="${v%"${v##*[![:space:]]}"}" ;;     # e gli spazi finali
    esac
    if [ -z "$v" ]; then
        v="${2:-}"
    fi
    printf '%s' "$v"
}

# Il file .env è fornito con l'ambiente: se manca ci si ferma
require_env() {
    if [ ! -f "$LAMP_DIR/.env" ]; then
        echo "ERRORE: file .env non trovato in $LAMP_DIR (è incluso nello zip dell'ambiente: ripristinalo)" &gt;&amp;2
        exit 1
    fi
}

# Carica le credenziali del database dal .env nelle variabili DB_USER, DB_PASS, DB_PORT
lamp_load_db_config() {
    DB_USER="$(env_get DB_USER root)"
    DB_PASS="$(env_get DB_PASSWORD)"
    DB_PORT="$(env_get DB_PORT 3306)"
    if [ -z "$DB_PASS" ]; then
        echo "ERRORE: DB_PASSWORD non impostata nel file $LAMP_DIR/.env" &gt;&amp;2
        return 1
    fi
    return 0
}

# =============================================================
# Cartelle dei backup (percorsi assoluti, create se non esistono)
# =============================================================

# resolve_dir NOME_CHIAVE PERCORSO -&gt; stampa il percorso (senza "/" finale) dopo averlo creato
resolve_dir() {
    local key="$1" p="$2"
    # $HOME, ${HOME} o ~ all'inizio del percorso valgono la home dell'utente corrente
    case "$p" in
        '$HOME'|'$HOME/'*)     p="$HOME${p#\$HOME}" ;;
        '${HOME}'|'${HOME}/'*) p="$HOME${p#\$\{HOME\}}" ;;
        '~'|'~/'*)             p="$HOME${p#\~}" ;;
    esac
    case "$p" in
        /*) ;;
        *) echo "ERRORE: $key nel file .env deve essere un percorso assoluto (valore: '$p')" &gt;&amp;2; return 1 ;;
    esac
    p="${p%/}"
    [ -n "$p" ] || { echo "ERRORE: $key non può essere la radice del file system" &gt;&amp;2; return 1; }
    mkdir -p "$p" || { echo "ERRORE: impossibile creare la cartella $p ($key)" &gt;&amp;2; return 1; }
    printf '%s' "$p"
}

lamp_backup_dir() {
    resolve_dir PATH_BACKUP "$(env_get PATH_BACKUP "$HOME/_backup")"
}

# Cartella dei backup di tutti i database: DB_PATH_BACKUP nel .env, altrimenti &lt;PATH_BACKUP&gt;/dbs
lamp_db_backup_dir() {
    local base
    base="$(lamp_backup_dir)" || return 1
    resolve_dir DB_PATH_BACKUP "$(env_get DB_PATH_BACKUP "$base/dbs")"
}

# Cartella dei backup di www e dei file conf di Apache: WWW_PATH_BACKUP nel .env, altrimenti &lt;PATH_BACKUP&gt;/www
lamp_www_backup_dir() {
    local base
    base="$(lamp_backup_dir)" || return 1
    resolve_dir WWW_PATH_BACKUP "$(env_get WWW_PATH_BACKUP "$base/www")"
}

lamp_wp_backup_dir() {
    local base
    base="$(lamp_backup_dir)" || return 1
    resolve_dir WP_PATH_BACKUP "$(env_get WP_PATH_BACKUP "$base/wordpress")"
}

# =============================================================
# Formati degli archivi: zip | bz2 (.tar.bz2) | 7z
# =============================================================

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

# Formato scelto con BACKUP_FORMAT nel .env (validato)
backup_format() {
    local f
    f="$(env_get BACKUP_FORMAT bz2 | tr 'A-Z' 'a-z')"
    case "$f" in
        zip|bz2|7z) printf '%s' "$f" ;;
        *) echo "ERRORE: BACKUP_FORMAT='$f' non valido nel file .env (valori ammessi: zip, bz2, 7z)" &gt;&amp;2; return 1 ;;
    esac
}

format_ext() {
    case "$1" in
        bz2) printf 'tar.bz2' ;;
        zip) printf 'zip' ;;
        7z)  printf '7z' ;;
    esac
}

archive_kind() {      # nome file -&gt; bz2 | zip | 7z
    case "$1" in
        *.tar.bz2) printf 'bz2' ;;
        *.zip)     printf 'zip' ;;
        *.7z)      printf '7z' ;;
        *) return 1 ;;
    esac
}

# Strumenti per CREARE un archivio. Imposta SEVENZ e SNL.
# SNL: 7-Zip moderno salva i link simbolici come link con -snl (p7zip 16.02 lo fa già e non conosce l'opzione)
check_tools_create() {
    local help
    SEVENZ=""
    SNL=""
    case "$1" in
        zip) command -v zip &gt;/dev/null 2&gt;&amp;1 || { echo "ERRORE: comando 'zip' non trovato sull'host" &gt;&amp;2; return 1; } ;;
        bz2) command -v bzip2 &gt;/dev/null 2&gt;&amp;1 || { echo "ERRORE: comando 'bzip2' non trovato sull'host" &gt;&amp;2; return 1; } ;;
        7z)  SEVENZ="$(find_7z)" || { echo "ERRORE: 7-Zip non trovato sull'host (comando 7zz, 7z o 7za): installalo oppure usa un altro BACKUP_FORMAT" &gt;&amp;2; return 1; }
             help="$("$SEVENZ" 2&gt;&amp;1 | head -n 3 || true)"
             if [[ "$help" != *p7zip* ]]; then SNL="-snl"; fi ;;
    esac
    return 0
}

# Strumenti per ESTRARRE un archivio. Imposta SEVENZ e SNLD.
# SNLD: 7-Zip moderno rifiuta i link simbolici relativi (es. public/storage di Laravel) senza -snld
check_tools_extract() {
    local help
    SEVENZ=""
    SNLD=""
    case "$1" in
        zip) command -v unzip &gt;/dev/null 2&gt;&amp;1 || { echo "ERRORE: comando 'unzip' non trovato sull'host" &gt;&amp;2; return 1; } ;;
        bz2) command -v bzip2 &gt;/dev/null 2&gt;&amp;1 || { echo "ERRORE: comando 'bzip2' non trovato sull'host" &gt;&amp;2; return 1; } ;;
        7z)  SEVENZ="$(find_7z)" || { echo "ERRORE: 7-Zip non trovato sull'host (comando 7zz, 7z o 7za)" &gt;&amp;2; return 1; }
             help="$("$SEVENZ" 2&gt;&amp;1 | head -n 3 || true)"
             if [[ "$help" != *p7zip* ]]; then SNLD="-snld"; fi ;;
    esac
    return 0
}

# archive_create FORMATO FILE_ARCHIVIO CARTELLA_BASE ELEMENTI...
# (dopo check_tools_create). Gli ELEMENTI sono percorsi relativi a CARTELLA_BASE.
# L'archivio è leggibile solo dal proprietario (umask 077).
# Codice 1 di tar/7z = avviso non fatale (file cambiato mentre veniva letto): si segnala e si prosegue.
archive_create() {
    local fmt="$1" out="$2" base="$3" rc had_e=0
    shift 3
    if [[ $- == *e* ]]; then had_e=1; fi
    set +e
    case "$fmt" in
        bz2) ( umask 077; tar -cjf "$out" -C "$base" "$@" ) ;;
        zip) ( umask 077; cd "$base" &amp;&amp; zip -qry "$out" "$@" ) ;;
        7z)  ( umask 077; cd "$base" &amp;&amp; "$SEVENZ" a -bso0 -bsp0 $SNL "$out" "$@" ) ;;
    esac
    rc=$?
    if [ "$had_e" -eq 1 ]; then set -e; fi
    if [ "$rc" -gt 1 ] || { [ "$rc" -eq 1 ] &amp;&amp; [ "$fmt" = "zip" ]; }; then
        echo "ERRORE: creazione dell'archivio fallita (codice $rc)" &gt;&amp;2
        return 1
    fi
    if [ "$rc" -eq 1 ]; then
        echo "[ATTENZIONE] Avviso non fatale: alcuni file sono cambiati o non erano leggibili durante la lettura."
    fi
    return 0
}

# archive_extract ARCHIVIO CARTELLA_DESTINAZIONE  (dopo check_tools_extract)
archive_extract() {
    case "$1" in
        *.tar.bz2) tar -xf "$1" -C "$2" ;;
        *.zip)     unzip -q -o "$1" -d "$2" ;;
        *.7z)      "$SEVENZ" x -y -bso0 -bsp0 $SNLD -o"$2" "$1" ;;
        *) return 1 ;;
    esac
}

# archive_has ARCHIVIO PERCORSO_NELL_ARCHIVIO -&gt; 0 se l'elemento è presente  (dopo check_tools_extract)
archive_has() {
    case "$1" in
        *.tar.bz2) tar -tf "$1" 2&gt;/dev/null | grep -Fx "$2" &gt;/dev/null ;;
        *.zip)     unzip -Z1 "$1" 2&gt;/dev/null | grep -Fx "$2" &gt;/dev/null ;;
        *.7z)      "$SEVENZ" l -slt "$1" 2&gt;/dev/null | grep -Fx "Path = $2" &gt;/dev/null ;;
        *) return 1 ;;
    esac
}

# =============================================================
# Docker e MariaDB (richiedono lamp_load_db_config)
# =============================================================

is_running() {
    [ "$(docker inspect -f '{{.State.Running}}' "$1" 2&gt;/dev/null || true)" = "true" ]
}

db_exec()   { docker exec "$DB_CONTAINER" mariadb -u"$DB_USER" -p"$DB_PASS" "$@"; }
db_exec_i() { docker exec -i "$DB_CONTAINER" mariadb -u"$DB_USER" -p"$DB_PASS" "$@"; }

wait_db() {
    local i
    for i in $(seq 1 60); do
        if db_exec -e "SELECT 1" &gt;/dev/null 2&gt;&amp;1; then
            return 0
        fi
        sleep 2
    done
    return 1
}

# Elenco dei database dell'utente (esclusi quelli di sistema), uno per riga
list_user_dbs() {
    local all
    all="$(db_exec -N -e "SHOW DATABASES;")" || return 1
    printf '%s\n' "$all" | grep -Ev '^(mysql|information_schema|performance_schema|sys|phpmyadmin)$' || true
}

# =============================================================
# Alias di rete dei siti (i container risolvono i domini dei siti)
# =============================================================

# Domini dei siti = ServerName di apache/vhosts/*.conf (escluso localhost), uno per riga
vhost_domains() {
    local f
    for f in "$LAMP_DIR"/apache/vhosts/*.conf; do
        [ -f "$f" ] || continue
        awk '/^[[:space:]]*ServerName[[:space:]]/ { print $2; exit }' "$f"
    done | grep -v '^localhost$' | sort -u || true
}

# Rigenera docker-compose.override.yml con un alias di rete per ogni dominio e,
# se gli alias sono cambiati, ricrea il container apache (necessario per applicarli).
apache_sync_aliases() {
    local file="$LAMP_DIR/docker-compose.override.yml" tmp d
    tmp="$(mktemp)"
    {
        echo "# Generato da lamp_gestione.sh / restore_full.sh: NON modificare a mano (viene riscritto)."
        echo "# Un alias per ogni ServerName in apache/vhosts/*.conf."
        echo "services:"
        echo "  apache:"
        echo "    networks:"
        echo "      lamp_network:"
        if [ -n "$(vhost_domains)" ]; then
            echo "        aliases:"
            while IFS= read -r d; do
                [ -n "$d" ] &amp;&amp; echo "          - ${d}"
            done &lt; &lt;(vhost_domains)
        else
            echo "        aliases: []"
        fi
    } &gt; "$tmp"
    if [ -f "$file" ] &amp;&amp; cmp -s "$tmp" "$file"; then
        rm -f "$tmp"
        return 0
    fi
    cat "$tmp" &gt; "$file" &amp;&amp; rm -f "$tmp" || { rm -f "$tmp"; echo "ERRORE: impossibile scrivere $file" &gt;&amp;2; return 1; }
    echo "-&gt; Alias di rete aggiornati in docker-compose.override.yml"
    if is_running "$APACHE_CONTAINER"; then
        echo "-&gt; Ricreo il container apache per applicare gli alias..."
        ( cd "$LAMP_DIR" &amp;&amp; docker compose up -d apache ) \
            || { echo "[ATTENZIONE] Ricreazione di apache fallita: lancia 'docker compose up -d apache'" &gt;&amp;2; return 1; }
    fi
}

# Vecchi virtualhost "&lt;VirtualHost *:80&gt;" (es. da un backup) -&gt; "&lt;VirtualHost *:${APACHE_PORT}&gt;"
# (la stringa ${APACHE_PORT} resta letterale: la espande Apache)
vhosts_normalize_port() {
    local f
    for f in "$LAMP_DIR"/apache/vhosts/*.conf; do
        [ -f "$f" ] || continue
        sed -i 's/&lt;VirtualHost \*:80&gt;/&lt;VirtualHost *:${APACHE_PORT}&gt;/' "$f" || true
    done
    return 0
}</code></pre>

<h2>Lo script di gestione</h2>
<p>
  Il file <code>lamp_gestione.sh</code> mostra un menu. Con <code>backup_full.sh</code> e
  <code>restore_full.sh</code> non è riportato per intero in questo articolo: sono tutte operazioni che si possono
  fare anche a mano, come descritto nelle altre sezioni. Le voci sono queste:
</p>
<table>
  <caption>Voci del menu di lamp_gestione.sh</caption>
  <thead>
    <tr><th scope="col">Voce</th><th scope="col">Cosa fa</th></tr>
  </thead>
  <tbody>
    <tr><th scope="row">1</th><td>Avvia i container</td></tr>
    <tr><th scope="row">2</th><td>Ferma i container</td></tr>
    <tr><th scope="row">3</th><td>Riavvia i container</td></tr>
    <tr><th scope="row">4</th><td>Ricostruisce tutto da zero con le immagini aggiornate</td></tr>
    <tr>
      <th scope="row">5</th>
      <td>Applica le modifiche ai file di configurazione, senza cancellare nulla</td>
    </tr>
    <tr>
      <th scope="row">6</th>
      <td>Nuovo sito: cartella, virtual host, riga nel file hosts e alias di rete</td>
    </tr>
    <tr><th scope="row">7</th><td>WordPress: crea, backup, restore e cancellazione di istanze</td></tr>
    <tr><th scope="row">8</th><td>Sincronizza gli alias di rete con i virtual host</td></tr>
    <tr><th scope="row">9</th><td>Backup di tutti i database, un file .sql completo per ciascuno</td></tr>
    <tr><th scope="row">10</th><td>Mostra gli indirizzi di phpMyAdmin e dei siti</td></tr>
    <tr><th scope="row">11</th><td>Backup di <code>www/</code> e dei file <code>.conf</code> di Apache</td></tr>
    <tr>
      <th scope="row">12</th>
      <td>Rimuove un sito: cartella, database, conf, riga nel file hosts, alias e log</td>
    </tr>
  </tbody>
</table>
<p>
  I backup creano ogni volta una cartella con data e ora (<code>AAAA-MM-GG_HH-MM-SS</code>) dentro la cartella
  indicata nel <code>.env</code>. I dump dei database sono completi: struttura, dati, routine, trigger ed eventi,
  esclusi i database di sistema e quello di phpMyAdmin.
</p>

<h2>Aggiungere un sito a mano</h2>
<p>Esempio con il dominio <code>miosito.local</code>.</p>
<ol>
  <li>
    Crea la cartella <code>www/miosito/</code> e copiaci il sito. I file devono appartenere all’utente indicato da
    <code>USER_UID</code> e <code>USER_GID</code>.
  </li>
  <li>
    Crea <code>apache/vhosts/miosito.conf</code> partendo da <code>utenti.conf</code>: cambia <code>ServerName</code>,
    <code>DocumentRoot</code>, <code>&lt;Directory&gt;</code> e i nomi dei log e lascia
    <code>*:${APACHE_PORT}</code>.
  </li>
  <li>
    Aggiungi <code>127.0.0.1 miosito.local</code> al file hosts della macchina da cui navighi.
  </li>
  <li>
    Aggiungi <code>- miosito.local</code> sotto <code>aliases:</code> in <code>docker-compose.override.yml</code>
    (se il file non esiste, crealo come nell’esempio visto sopra).
  </li>
  <li>
    Esegui <code>docker compose up -d apache</code>: ricrea Apache, che rilegge anche i virtual host.
  </li>
  <li>
    Se il sito usa un database, crealo da phpMyAdmin e importa il dump. Nel sito usa come host
    <code>mariadb</code>, la porta <code>DB_PORT</code> e utente e password del <code>.env</code>.
  </li>
  <li>
    Per un WordPress importato, <code>siteurl</code> e <code>home</code> devono essere
    <code>http://miosito.local:8001</code>. Se vengono da un altro ambiente serve un search-replace sul database,
    che gestisca anche i dati serializzati.
  </li>
  <li>Verifica con il comando <code>curl</code> visto sopra.</li>
</ol>
<p>Il virtual host del nuovo sito:</p>
<pre data-code-preview><code>&lt;VirtualHost *:${APACHE_PORT}&gt;
    ServerName miosito.local
    DocumentRoot /var/www/html/miosito
    &lt;Directory /var/www/html/miosito&gt;
        DirectoryIndex index.php index.html
        Options FollowSymLinks
        AllowOverride All
        Require all granted
    &lt;/Directory&gt;

    ErrorLog ${APACHE_LOG_DIR}/miosito-error.log
    CustomLog ${APACHE_LOG_DIR}/miosito-access.log combined
&lt;/VirtualHost&gt;</code></pre>
<p>
  Per rimuovere il sito cancella cartella, virtual host, riga nel file hosts e riga dell’alias, poi esegui di
  nuovo <code>docker compose up -d apache</code>.
</p>

<h2>Accesso solo locale, LAN o internet</h2>
<p>
  La scelta riguarda tutti i siti insieme, non il singolo sito. Le modifiche alle porte si applicano con
  <code>docker compose up -d</code>.
</p>
<h3>Solo locale</h3>
<ol>
  <li>
    In <code>docker-compose.yml</code>, per <code>apache</code> e <code>phpmyadmin</code>, commenta la riga della
    porta e scommenta quella con <code>127.0.0.1</code>.
  </li>
  <li>Esegui <code>docker compose up -d</code>.</li>
  <li>Nel file hosts della macchina usa <code>127.0.0.1 miosito.local</code>.</li>
</ol>
<h3>Solo LAN</h3>
<p>È la configurazione di default: le porte sono pubblicate su tutte le interfacce.</p>
<ol>
  <li>
    Su ogni PC che deve navigare aggiungi nel file hosts <code>IP_LAN_SERVER miosito.local</code>, con l’indirizzo
    del server nella tua rete, oppure un record nel DNS della rete.
  </li>
  <li>Usa sempre la porta nell’URL: <code>http://miosito.local:8001</code>.</li>
  <li>
    Se non risponde, controlla il firewall del server e che la porta sia in ascolto con
    <code>ss -ltn | grep 8001</code>.
  </li>
</ol>
<h3>Accesso da internet</h3>
<p>
  Non lo consiglio con questa configurazione: PHP mostra tutti gli errori, non c’è HTTPS, e la password del database
  è quella che hai messo nel <code>.env</code>. Se devi farlo:
</p>
<ol>
  <li>
    Usa un dominio reale (<code>.local</code> non funziona su internet) con un record A verso l’IP pubblico del
    router.
  </li>
  <li>
    Sul router inoltra la porta TCP di <code>APACHE_PORT</code> verso il server. Non inoltrare la porta di
    phpMyAdmin né quella del database.
  </li>
  <li>
    Il dominio reale deve essere il <code>ServerName</code> del sito e anche il suo alias di rete.
  </li>
  <li>
    Cambia la password del database, imposta <code>display_errors = Off</code> in <code>php.ini-custom</code> e
    ricostruisci l’immagine con <code>docker compose up -d --build</code>.
  </li>
  <li>
    Per HTTPS e per le porte 80 e 443 serve un reverse proxy con certificato davanti ad Apache, che qui non è
    incluso.
  </li>
</ol>

<h2>Dove sono i log</h2>
<p>
  Nella cartella <code>logs/</code> dell’ambiente, che resta sull’host anche se cancelli i container. Ogni sito ha
  <code>nomesito-error.log</code> e <code>nomesito-access.log</code>. Gli errori di PHP finiscono nel log degli errori
  del virtual host.
</p>

<h2>Avvertenze sull’ambiente di sviluppo</h2>
<ul>
  <li>
    È un ambiente di sviluppo: <code>display_errors</code> è attivo e <code>info.php</code> espone la
    configurazione.
  </li>
  <li>Cambia la password del database prima del primo avvio, perché poi vale quella del volume già creato.</li>
  <li>Dopo ogni cambio di <code>APACHE_PORT</code> serve <code>docker compose up -d --build</code>.</li>
</ul>

<h2>Lamp_prod: la versione per la produzione</h2>
<p>
  L’ambiente descritto fin qui è pensato per lo sviluppo locale: i siti sono su <code>http://dominio:8001</code>,
  gli errori di PHP sono visibili e il dominio si risolve con il file hosts. Per un server online ho ricavato una
  copia, <code>Lamp_prod</code>, con la stessa struttura e gli stessi script ma con HTTPS e impostazioni da
  produzione. La versione di sviluppo resta com’è. Questa versione è più recente e va provata su un server reale
  prima di affidarle siti importanti.
</p>

<h3>Le differenze in sintesi</h3>
<table>
  <caption>Differenze tra Lamp (sviluppo) e Lamp_prod (produzione)</caption>
  <thead>
    <tr>
      <th scope="col">Aspetto</th>
      <th scope="col">Lamp (sviluppo)</th>
      <th scope="col">Lamp_prod (produzione)</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">Indirizzo dei siti</th>
      <td><code>http://dominio:8001</code>, dominio nel file hosts</td>
      <td><code>https://dominio</code>, dominio reale con record DNS verso il server</td>
    </tr>
    <tr>
      <th scope="row">HTTPS</th>
      <td>Assente</td>
      <td>Proxy Caddy con certificati Let’s Encrypt automatici</td>
    </tr>
    <tr>
      <th scope="row">Porte pubblicate</th>
      <td>Apache (8001) e phpMyAdmin (8000) su tutte le interfacce</td>
      <td>Solo 80 e 443 (proxy); phpMyAdmin solo su <code>127.0.0.1</code></td>
    </tr>
    <tr>
      <th scope="row">Porta di Apache</th>
      <td><code>APACHE_PORT</code>, uguale dentro e fuori il container</td>
      <td>80 interna, nessuna porta pubblicata</td>
    </tr>
    <tr>
      <th scope="row">Alias di rete</th>
      <td>Sul servizio <code>apache</code></td>
      <td>Sul servizio <code>proxy</code></td>
    </tr>
    <tr>
      <th scope="row">File hosts</th>
      <td>Modificato dagli script</td>
      <td>Non usato</td>
    </tr>
    <tr>
      <th scope="row">Errori PHP</th>
      <td>Mostrati nella pagina</td>
      <td>Solo nei log; <code>expose_php</code> spento, cookie di sessione sicuri</td>
    </tr>
    <tr>
      <th scope="row">Immagine Apache</th>
      <td>Con Node.js e Dart Sass</td>
      <td>Senza, con il modulo <code>remoteip</code> e la configurazione di produzione</td>
    </tr>
    <tr>
      <th scope="row">Virtual host di default</th>
      <td>Mostra l’elenco delle cartelle di <code>www/</code></td>
      <td>Risponde 403</td>
    </tr>
    <tr>
      <th scope="row">Pagine di prova</th>
      <td><code>info.php</code> e il sito <code>utenti</code></td>
      <td>Nessuna</td>
    </tr>
    <tr>
      <th scope="row">File .env</th>
      <td>Password <code>root</code>, nessun obbligo</td>
      <td>Password ed email da cambiare: gli script si fermano con i valori di esempio</td>
    </tr>
    <tr>
      <th scope="row">Costanti WordPress</th>
      <td>Revisioni limitate, aggiornamenti del core disattivati, upload non filtrati</td>
      <td>Revisioni limitate e modifica dei file dal pannello disattivata</td>
    </tr>
    <tr>
      <th scope="row">Nomi dei container</th>
      <td><code>lamp_*</code></td>
      <td><code>lamp_prod_*</code></td>
    </tr>
    <tr>
      <th scope="row">Certificati</th>
      <td>Non presenti</td>
      <td>Cartella <code>proxy/data</code> sull’host, fuori dai backup</td>
    </tr>
  </tbody>
</table>

<h3>Il proxy HTTPS</h3>
<p>
  Il servizio <code>proxy</code> usa Caddy ed è l’unico raggiungibile da internet. Ottiene e rinnova da solo i
  certificati per i domini configurati e inoltra le richieste ad Apache sulla porta 80 interna. Apache e MariaDB
  non hanno porte pubblicate, e phpMyAdmin è legato a <code>127.0.0.1</code>. I certificati stanno in
  <code>proxy/data</code>, una cartella dell’host: così non si perdono se ricostruisci l’ambiente da zero.
</p>
<pre data-code-preview><code>x-logging: &amp;default-logging
  driver: json-file
  options:
    max-size: "10m"
    max-file: "3"

services:
  # Proxy HTTPS: è l'unico servizio raggiungibile da internet (porte 80 e 443).
  # Ottiene e rinnova da solo i certificati Let's Encrypt per i domini in proxy/sites/.
  proxy:
    image: caddy:2
    container_name: lamp_prod_proxy
    restart: unless-stopped
    environment:
      ACME_EMAIL: ${ACME_EMAIL:?Imposta ACME_EMAIL nel file .env}
    ports:
      - "80:80"
      - "443:443"
    volumes:
      - ./proxy/Caddyfile:/etc/caddy/Caddyfile:ro
      - ./proxy/sites:/etc/caddy/sites:ro
      # Certificati e stato di Caddy: cartelle dell'host, così non si perdono ricostruendo l'ambiente
      - ./proxy/data:/data
      - ./proxy/config:/config
    depends_on:
      - apache
    # Gli alias dei domini dei siti stanno in docker-compose.override.yml (generato dagli script)
    networks:
      lamp_network: {}
    logging: *default-logging

  # Apache + PHP: nessuna porta pubblicata, lo raggiunge solo il proxy sulla rete Docker (porta 80 interna)
  apache:
    build:
      context: ./apache
      dockerfile: Dockerfile
      args:
        PHP_VERSION: ${PHP_VERSION:-8.6}
    container_name: lamp_prod_apache
    restart: unless-stopped
    env_file:
      - ./apache/env.list
    environment:
      USER_UID: ${USER_UID}
      USER_GID: ${USER_GID}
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

  # MariaDB: nessuna porta pubblicata, la raggiungono solo gli altri container
  mariadb:
    image: mariadb:latest
    container_name: lamp_prod_mariadb
    restart: unless-stopped
    environment:
      MARIADB_ROOT_PASSWORD: ${DB_PASSWORD:?Imposta DB_PASSWORD nel file .env}
    # Porta di MariaDB nella rete Docker (DB_PORT nel file .env)
    command: --port=${DB_PORT:-3306}
    volumes:
      - mariadb_data:/var/lib/mysql
    networks:
      - lamp_network
    logging: *default-logging

  # phpMyAdmin: raggiungibile SOLO dal server stesso (127.0.0.1). Da fuori si usa un tunnel SSH.
  phpmyadmin:
    image: phpmyadmin:latest
    container_name: lamp_prod_phpmyadmin
    restart: unless-stopped
    environment:
      PMA_HOST: mariadb
      PMA_PORT: ${DB_PORT:-3306}
      UPLOAD_LIMIT: 128M
    ports:
      - "127.0.0.1:${PHPMYADMIN_PORT:-8000}:80"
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
<p>
  La configurazione del proxy è un file principale, con le impostazioni comuni, e un file per ogni sito nella
  cartella <code>proxy/sites</code>. Il file <code>00-readme.caddy</code> contiene solo commenti: è un segnaposto, così
  la direttiva <code>import</code> ha sempre almeno un file da leggere anche quando non ci sono siti.
</p>
<pre data-code-preview><code># Configurazione del proxy HTTPS (Caddy).
# Un file per sito in proxy/sites/&lt;dominio&gt;.caddy (li crea lamp_gestione.sh).
# Certificati Let's Encrypt automatici: l'email arriva da ACME_EMAIL nel file .env.

{
	email {$ACME_EMAIL}
}

# Impostazioni comuni a tutti i siti
(common) {
	encode zstd gzip
	header {
		X-Content-Type-Options "nosniff"
		Referrer-Policy "strict-origin-when-cross-origin"
		Strict-Transport-Security "max-age=31536000"
		-Server
	}
}

import /etc/caddy/sites/*.caddy</code></pre>
<p>Questo è il file che gli script generano per un sito, qui con il dominio <code>miosito.it</code>:</p>
<pre><code>miosito.it {
	import common
	reverse_proxy apache:80
}</code></pre>
<p>
  Gli alias di rete stanno ora sul proxy. Quando WordPress controlla la propria REST API chiama
  <code>https://miosito.it</code> dall’interno del container: con l’alias la richiesta resta nella rete Docker e
  arriva al proxy, che presenta il certificato vero, senza dover uscire verso l’IP pubblico del server e rientrare.
  Il file generato è questo:
</p>
<pre><code>services:
  proxy:
    networks:
      lamp_network:
        aliases:
          - miosito.it</code></pre>

<h3>Apache dietro il proxy</h3>
<p>
  Il Dockerfile perde Node.js e Dart Sass, che servono allo sviluppo e non a servire siti, e abilita il modulo
  <code>remoteip</code>. Apache ascolta sulla porta 80 predefinita, quindi la modifica di <code>ports.conf</code>
  basata su <code>APACHE_PORT</code> non c’è più.
</p>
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

# --- Moduli Apache necessari per i permalink di WordPress e simili ---
# remoteip: IP reale del visitatore (inoltrato dal proxy) nei log di Apache
RUN a2enmod rewrite headers expires remoteip
RUN echo "ServerName localhost" &gt;&gt; /etc/apache2/apache2.conf

# --- Impostazioni di produzione di Apache (ServerTokens, RemoteIP, HTTPS dietro proxy) ---
# Apache ascolta sulla porta 80 interna: la raggiunge solo il proxy, nessuna porta è pubblicata sull'host.
COPY conf/zz-prod.conf /etc/apache2/conf-available/zz-prod.conf
RUN a2enconf zz-prod

# --- php.ini ottimizzato per WordPress / CMS moderni ---
COPY php.ini-custom /usr/local/etc/php/conf.d/zz-custom.ini

# --- Entrypoint per allineare UID/GID di www-data a quelli dell'host ---
COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

WORKDIR /var/www/html

ENTRYPOINT ["entrypoint.sh"]
CMD ["apache2-foreground"]</code></pre>
<p>
  Il file <code>zz-prod.conf</code> è caricato per ultimo (da qui il prefisso <code>zz-</code>) in modo che i suoi
  valori prevalgano su quelli predefiniti di Debian. Nasconde la versione di Apache, legge l’IP reale del visitatore
  dall’header <code>X-Forwarded-For</code>, accettandolo solo dalle reti private di Docker, e segnala a PHP e a
  WordPress che la richiesta originale era in HTTPS.
</p>
<pre data-code-preview><code># Impostazioni di produzione di Apache (caricato per ultimo: il prefisso zz- fa vincere questi valori)

ServerTokens Prod
ServerSignature Off
TraceEnable Off

# Apache è raggiungibile solo dal proxy: l'IP reale del visitatore arriva nell'header X-Forwarded-For
# (usato nei log) e solo i proxy delle reti Docker/private sono considerati fidati.
RemoteIPHeader X-Forwarded-For
RemoteIPInternalProxy 10.0.0.0/8 172.16.0.0/12 192.168.0.0/16

# Il proxy termina HTTPS: avvisa PHP e WordPress che la richiesta originale era HTTPS
SetEnvIf X-Forwarded-Proto "^https$" HTTPS=on</code></pre>
<p>
  Il virtual host di default risponde a chi arriva con un nome non configurato e non serve nessun contenuto. Anche i
  virtual host dei siti ascoltano sulla porta 80 interna:
</p>
<pre data-code-preview><code># Virtualhost di default: risponde alle richieste con un nome non configurato. Non serve nessun contenuto.
&lt;VirtualHost *:80&gt;
    ServerName localhost
    DocumentRoot /var/www/html

    &lt;Directory /var/www/html&gt;
        Options -Indexes
        Require all denied
    &lt;/Directory&gt;

    ErrorLog ${APACHE_LOG_DIR}/localhost-error.log
    CustomLog ${APACHE_LOG_DIR}/localhost-access.log combined
&lt;/VirtualHost&gt;</code></pre>
<pre data-code-preview><code>&lt;VirtualHost *:80&gt;
    ServerName miosito.it
    DocumentRoot /var/www/html/miosito
    &lt;Directory /var/www/html/miosito&gt;
        DirectoryIndex index.php index.html
        Options FollowSymLinks
        AllowOverride All
        Require all granted
    &lt;/Directory&gt;

    ErrorLog ${APACHE_LOG_DIR}/miosito-error.log
    CustomLog ${APACHE_LOG_DIR}/miosito-access.log combined
&lt;/VirtualHost&gt;</code></pre>

<h3>PHP in produzione</h3>
<p>
  I limiti di caricamento restano quelli dello sviluppo. Cambiano gli errori, che non vengono più mostrati ai
  visitatori ma scritti nel log, la cache OPcache, che ricontrolla i file ogni due secondi, e alcune impostazioni di
  sicurezza.
</p>
<pre data-code-preview><code>; --- Limiti ---
memory_limit = 256M
upload_max_filesize = 128M
post_max_size = 128M
max_execution_time = 300
max_input_time = 300
max_input_vars = 3000
date.timezone = Europe/Rome

; --- OPcache (produzione: i file modificati vengono ricontrollati ogni 2 secondi) ---
opcache.enable=1
opcache.memory_consumption=192
opcache.interned_strings_buffer=16
opcache.max_accelerated_files=20000
opcache.validate_timestamps=1
opcache.revalidate_freq=2

; --- Errori: mai mostrati ai visitatori, solo nel log ---
error_reporting = E_ALL &amp; ~E_DEPRECATED
display_errors = Off
display_startup_errors = Off
log_errors = On
; error_log volutamente NON impostato: sotto Apache gli errori PHP vanno
; nell'ErrorLog del vhost, cioè nel file logs/&lt;sito&gt;-error.log sull'host.

; --- Sicurezza ---
expose_php = Off
zend.exception_ignore_args = On
session.cookie_httponly = 1
session.cookie_secure = 1
session.cookie_samesite = Lax
session.use_strict_mode = 1</code></pre>

<h3>Il file .env di produzione</h3>
<p>
  Spariscono <code>APACHE_PORT</code> e le opzioni di accesso locale, e compaiono <code>ACME_EMAIL</code>, usata da
  Let’s Encrypt, e una <code>DB_PASSWORD</code> di esempio. Gli script si rifiutano di partire finché password ed
  email sono quelle di esempio.
</p>
<pre data-code-preview><code># =====================================================================
# Configurazione dell'ambiente LAMP di PRODUZIONE. Unico punto in cui si definiscono
# credenziali e parametri: li leggono docker compose e tutti gli script.
# Formato: CHIAVE=valore (senza spazi attorno al "="). I commenti iniziano con "#".
# NON usare sezioni [nome] né commenti ";" : docker compose non le accetta.
# Nei valori evitare $ e # (e spazi senza virgolette); unica eccezione: $HOME all'inizio di PATH_BACKUP.
# =====================================================================

# ---- Utente del server (per i permessi dei file creati dai container) ----
# Valori dell'utente che possiede la cartella www: id -u e id -g
USER_UID=1000
USER_GID=1000

# ---- PHP ----
PHP_VERSION=8.6

# ---- HTTPS (proxy Caddy con certificati Let's Encrypt) ----
# ACME_EMAIL: obbligatoria; è l'email per Let's Encrypt (avvisi di scadenza e problemi sui certificati).
ACME_EMAIL=CAMBIA_QUESTA_EMAIL@esempio.it

# ---- Porte ----
# Pubblicate sul server solo la 80 e la 443 (proxy). Apache e MariaDB non hanno porte pubbliche.
# PHPMYADMIN_PORT: porta di phpMyAdmin, raggiungibile SOLO da 127.0.0.1 del server (da fuori: tunnel SSH,
# es. ssh -i /percorso/chiave_privata -L 8000:127.0.0.1:8000 utente@server, poi http://localhost:8000).
PHPMYADMIN_PORT=8000

# ---- [mariadb] ----
# DB_USER: l'amministratore creato da MariaDB è sempre "root".
# DB_PORT: porta di MariaDB nella rete Docker (usata da phpMyAdmin e dai siti WordPress).
# DB_PASSWORD: obbligatoria e DA CAMBIARE (gli script si rifiutano di partire con il valore di esempio);
#   vale al primo avvio, cioè quando il volume del database viene creato.
#   Per cambiarla dopo: ./backup_full.sh, modificare DB_PASSWORD, docker compose down -v,
#   ./lamp_gestione.sh opzione 1, poi ./restore_full.sh.
DB_PORT=3306
DB_USER=root
DB_PASSWORD=CAMBIA_QUESTA_PASSWORD

# ---- [backup] ----
# PATH_BACKUP: cartella radice di tutti i backup; percorso ASSOLUTO (all'inizio si può usare $HOME).
# Se non esiste viene creata. Predefinito: $HOME/_backup. Le cartelle dei backup specifici qui sotto,
# se lasciate vuote, sono sottocartelle di questa.
PATH_BACKUP=$HOME/_backup
# DB_PATH_BACKUP: percorso ASSOLUTO della cartella dei backup di tutti i database (lamp_gestione.sh,
# opzione 9); se non esiste viene creata. Ogni backup crea al suo interno una cartella con data e ora.
# Se vuoto: &lt;PATH_BACKUP&gt;/dbs
DB_PATH_BACKUP=
# WWW_PATH_BACKUP: percorso ASSOLUTO della cartella dei backup di www e dei file di configurazione
# (lamp_gestione.sh, opzione 11); se non esiste viene creata. Ogni backup crea al suo interno una
# cartella con data e ora. Se vuoto: &lt;PATH_BACKUP&gt;/www
WWW_PATH_BACKUP=
# Formato degli archivi: zip | bz2 | 7z
BACKUP_FORMAT=bz2

# ---- [wordpress] ----
# Valori proposti quando si crea una nuova istanza WordPress.
# WP_VERSION: latest oppure un numero di versione (es. 6.8.3)
WP_VERSION=latest
WP_LANGUAGE=en_US
# WP_CONSTANTS: NOME=valore|NOME=valore, scritte in wp-config.php dopo la definizione di WP_DEBUG
WP_CONSTANTS=WP_POST_REVISIONS=5|DISALLOW_FILE_EDIT=true
# WP_PATH_BACKUP: percorso ASSOLUTO della cartella dei backup WordPress; se non esiste viene creata.
# Se vuoto: &lt;PATH_BACKUP&gt;/wordpress
WP_PATH_BACKUP=</code></pre>

<h3>Script e libreria</h3>
<p>Le voci del menu sono le stesse, ma alcune si comportano in modo diverso:</p>
<ul>
  <li>
    <strong>Nuovo sito e WordPress (6 e 7):</strong> non toccano il file hosts. Creano il virtual host, il file del
    sito in <code>proxy/sites</code> e l’alias di rete, poi ricaricano Apache e il proxy.
  </li>
  <li>
    <strong>Applica modifiche (5):</strong> controlla anche la configurazione del proxy e la ricarica.
  </li>
  <li>
    <strong>Sincronizza alias (8):</strong> rigenera gli alias sul proxy e ricarica la configurazione.
  </li>
  <li>
    <strong>Mostra gli indirizzi (10):</strong> indica gli URL HTTPS dei siti e il comando per il tunnel verso
    phpMyAdmin.
  </li>
  <li>
    <strong>Backup (11) e backup completo:</strong> includono anche <code>proxy/Caddyfile</code> e
    <code>proxy/sites</code>, ma non i certificati.
  </li>
  <li>
    <strong>Rimuovi un sito (12):</strong> oltre a cartella, database, conf e log, toglie il file del sito dal proxy
    e cancella la copia locale del certificato. Il certificato non viene revocato.
  </li>
</ul>
<p>
  Nella libreria cambiano i nomi dei container, la funzione degli alias (ora <code>proxy_sync_aliases</code>) e
  compaiono le funzioni per il proxy, mostrate qui sotto insieme a <code>vhost_domains</code> e
  <code>vhosts_normalize_port</code>, che ora riporta tutti i virtual host alla porta 80.
</p>
<pre data-code-preview><code># =============================================================
# Proxy HTTPS (Caddy) e alias di rete dei siti
# =============================================================

# Domini dei siti = ServerName di apache/vhosts/*.conf (escluso localhost), uno per riga
vhost_domains() {
    local f
    for f in "$LAMP_DIR"/apache/vhosts/*.conf; do
        [ -f "$f" ] || continue
        awk '/^[[:space:]]*ServerName[[:space:]]/ { print $2; exit }' "$f"
    done | grep -v '^localhost$' | sort -u || true
}

# Rigenera docker-compose.override.yml con un alias di rete per ogni dominio sul servizio proxy e,
# se gli alias sono cambiati, ricrea il container proxy (necessario per applicarli; i certificati sono
# in proxy/data e non si perdono).
# Gli alias servono perché i siti (es. WordPress Site Health) chiamano il proprio URL https://dominio
# dall'interno del container: così la richiesta arriva al proxy invece di uscire verso l'IP pubblico.
proxy_sync_aliases() {
    local file="$LAMP_DIR/docker-compose.override.yml" tmp d
    tmp="$(mktemp)"
    {
        echo "# Generato da lamp_gestione.sh / restore_full.sh: NON modificare a mano (viene riscritto)."
        echo "# Un alias per ogni ServerName in apache/vhosts/*.conf."
        echo "services:"
        echo "  proxy:"
        echo "    networks:"
        echo "      lamp_network:"
        if [ -n "$(vhost_domains)" ]; then
            echo "        aliases:"
            while IFS= read -r d; do
                [ -n "$d" ] &amp;&amp; echo "          - ${d}"
            done &lt; &lt;(vhost_domains)
        else
            echo "        aliases: []"
        fi
    } &gt; "$tmp"
    if [ -f "$file" ] &amp;&amp; cmp -s "$tmp" "$file"; then
        rm -f "$tmp"
        return 0
    fi
    cat "$tmp" &gt; "$file" &amp;&amp; rm -f "$tmp" || { rm -f "$tmp"; echo "ERRORE: impossibile scrivere $file" &gt;&amp;2; return 1; }
    echo "-&gt; Alias di rete aggiornati in docker-compose.override.yml"
    if is_running "$PROXY_CONTAINER"; then
        echo "-&gt; Ricreo il container proxy per applicare gli alias (pochi secondi di interruzione)..."
        ( cd "$LAMP_DIR" &amp;&amp; docker compose up -d proxy ) \
            || { echo "[ATTENZIONE] Ricreazione del proxy fallita: lancia 'docker compose up -d proxy'" &gt;&amp;2; return 1; }
    fi
}

# Sito del proxy: proxy/sites/&lt;dominio&gt;.caddy (HTTPS automatico con Let's Encrypt, inoltro ad Apache)
caddy_write_site() {
    local domain="$1"
    mkdir -p "$LAMP_DIR/proxy/sites" || return 1
    cat &gt; "$LAMP_DIR/proxy/sites/${domain}.caddy" &lt;&lt;CONF
${domain} {
	import common
	reverse_proxy apache:80
}
CONF
}

caddy_remove_site() {
    rm -f "$LAMP_DIR/proxy/sites/${1}.caddy"
}

# Controlla e ricarica la configurazione del proxy senza interrompere le connessioni
proxy_reload() {
    if ! is_running "$PROXY_CONTAINER"; then
        echo "-&gt; Il proxy non è in esecuzione: la configurazione sarà letta al prossimo avvio."
        return 0
    fi
    if ! docker exec "$PROXY_CONTAINER" caddy validate --config /etc/caddy/Caddyfile &gt;/dev/null 2&gt;&amp;1; then
        echo "[ATTENZIONE] Configurazione del proxy non valida: non la ricarico. Controlla proxy/Caddyfile e proxy/sites/" &gt;&amp;2
        docker exec "$PROXY_CONTAINER" caddy validate --config /etc/caddy/Caddyfile &gt;&amp;2 || true
        return 1
    fi
    if docker exec "$PROXY_CONTAINER" caddy reload --config /etc/caddy/Caddyfile &gt;/dev/null 2&gt;&amp;1; then
        echo "-&gt; Proxy ricaricato"
    else
        echo "[ATTENZIONE] Reload del proxy non riuscito: prova 'docker compose restart proxy'" &gt;&amp;2
        return 1
    fi
}

# I virtualhost di Apache ascoltano sempre sulla porta 80 interna (la raggiunge solo il proxy).
# Riporta a "*:80" eventuali virtualhost con altre porte (es. ripristinati da un backup dell'ambiente di sviluppo).
vhosts_normalize_port() {
    local f
    for f in "$LAMP_DIR"/apache/vhosts/*.conf; do
        [ -f "$f" ] || continue
        sed -i -E 's/&lt;VirtualHost \*:[^&gt;]+&gt;/&lt;VirtualHost *:80&gt;/' "$f" || true
    done
    return 0
}</code></pre>

<h3>Mettere online un sito</h3>
<p>
  Partendo da un server con Docker installato, le porte 80 e 443 aperte e un dominio che punta al server:
</p>
<ol>
  <li>Decomprimi l’ambiente in una cartella a tua scelta, nella home dell’utente che gestirà i siti.</li>
  <li>
    Nel file <code>.env</code> imposta <code>USER_UID</code> e <code>USER_GID</code> (<code>id -u</code> e
    <code>id -g</code>), <code>ACME_EMAIL</code> e <code>DB_PASSWORD</code>.
  </li>
  <li>
    Avvia con la voce 1 del menu e controlla con <code>docker compose ps</code> che i quattro container siano in
    esecuzione.
  </li>
  <li>Scegli la voce 6 e scrivi il dominio completo, per esempio <code>miosito.it</code>.</li>
  <li>
    Apri <code>https://miosito.it</code>. Se non risponde subito, guarda cosa dice il proxy con
    <code>docker logs lamp_prod_proxy</code>.
  </li>
</ol>
<p>
  Per collegarti a phpMyAdmin dal tuo computer apri un tunnel SSH con la tua chiave privata, lascia la sessione
  aperta e vai su <code>http://localhost:8000</code>:
</p>
<pre><code>ssh -i /percorso/chiave_privata -L 8000:127.0.0.1:8000 utente@IP_SERVER</code></pre>
<p>
  Per rimuovere il sito usa la voce 12: ti chiede cartella, database e file conf, poi cancella anche il file del
  proxy, i log e il certificato locale. Prima fai un backup con le voci 9 e 11.
</p>

<h3>Cose da tenere presente</h3>
<ul>
  <li>
    Il certificato può essere emesso solo se il dominio punta già al server: senza il record DNS corretto il sito non
    è raggiungibile in HTTPS.
  </li>
  <li>
    Il proxy aggiunge l’header HSTS con validità di un anno: i browser ricorderanno che il sito si apre solo in
    HTTPS.
  </li>
  <li>
    Ogni nuovo sito ricrea il container del proxy per applicare l’alias: c’è un’interruzione di pochi secondi su
    tutti i siti.
  </li>
  <li>
    I certificati non sono nei backup: Caddy li richiede di nuovo. Se rifai spesso l’ambiente da zero, conserva la
    cartella <code>proxy/data</code>, perché Let’s Encrypt limita le richieste.
  </li>
  <li>
    Un backup di WordPress preso dall’ambiente di sviluppo ha nel database indirizzi con
    <code>http://dominio:8001</code>: <code>siteurl</code> e <code>home</code> vanno portati a
    <code>https://dominio</code>.
  </li>
  <li>
    Lamp e Lamp_prod sulla stessa macchina hanno nomi di container diversi, ma phpMyAdmin usa in entrambi la porta
    8000 e la radice dei backup di default è la stessa, <code>$HOME/_backup</code>.
  </li>
</ul>


<h2>Allegati</h2>
<p>
  <a class="button" href="<?= $asset('Lamp.zip') ?>" download>
    <span class="icon icon-download" aria-hidden="true"></span>
    Scarica Lamp.zip
  </a>
  <a class="button" href="<?= $asset('Lamp_prod.zip') ?>" download>
    <span class="icon icon-download" aria-hidden="true"></span>
    Scarica Lamp produzione.zip
  </a>
</p>