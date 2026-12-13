
<h2>Installazione</h2>

<h3>Ubuntu Debian</h3>

<p>Per prima cosa rimuovere i seguenti pacchetti che possono dare conflitto</p>

<pre><code># comando ubuntu
sudo apt remove $(dpkg --get-selections docker.io docker-compose docker-compose-v2 docker-doc podman-docker containerd runc | cut -f1)

# comando debian
sudo apt remove $(dpkg --get-selections docker.io docker-compose docker-doc podman-docker containerd runc | cut -f1)</code></pre>

<p>Impostiamo il repository apt (ubuntu)</p>

<pre><code># Add Docker's official GPG key:
sudo apt update
sudo apt install ca-certificates curl
sudo install -m 0755 -d /etc/apt/keyrings
sudo curl -fsSL https://download.docker.com/linux/ubuntu/gpg -o /etc/apt/keyrings/docker.asc
sudo chmod a+r /etc/apt/keyrings/docker.asc

# Add the repository to Apt sources:
sudo tee /etc/apt/sources.list.d/docker.sources &lt;&lt;EOF
Types: deb
URIs: https://download.docker.com/linux/ubuntu
Suites: $(. /etc/os-release &amp;&amp; echo "${UBUNTU_CODENAME:-$VERSION_CODENAME}")
Components: stable
Architectures: $(dpkg --print-architecture)
Signed-By: /etc/apt/keyrings/docker.asc
EOF

sudo apt update</code></pre>

<p>Impostiamo il repository apt (Debian)</p>

<pre><code># Add Docker's official GPG key:
sudo apt update
sudo apt install ca-certificates curl
sudo install -m 0755 -d /etc/apt/keyrings
sudo curl -fsSL https://download.docker.com/linux/debian/gpg -o /etc/apt/keyrings/docker.asc
sudo chmod a+r /etc/apt/keyrings/docker.asc

# Add the repository to Apt sources:
sudo tee /etc/apt/sources.list.d/docker.sources &lt;&lt;EOF
Types: deb
URIs: https://download.docker.com/linux/debian
Suites: $(. /etc/os-release &amp;&amp; echo "$VERSION_CODENAME")
Components: stable
Architectures: $(dpkg --print-architecture)
Signed-By: /etc/apt/keyrings/docker.asc
EOF

sudo apt update</code></pre>

<p>Infine installiamo docker</p>

<pre><code>sudo apt install docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin</code></pre>

<p>Veirfichiamo che il servizio sia avviato</p>

<pre><code>sudo systemctl status docker</code></pre>

<p>E nel caso avviamolo</p>

<pre><code>sudo systemctl start docker</code></pre>

<h3>Fedora / RHEL Linux</h3>

<p>Rimuoviamo i pacchetti che posono dare conflitto</p>

<pre><code>sudo dnf remove docker docker-client docker-client-latest docker-common docker-latest docker-latest-logrotate docker-logrotate docker-selinux docker-engine-selinux docker-engine podman runc</code></pre>

<p>Impostiamo il repository con i seguenti comandi</p>

<pre><code># rhel linux
sudo dnf -y install dnf-plugins-core
sudo dnf config-manager --add-repo https://download.docker.com/linux/rhel/docker-ce.repo

# fedora
sudo dnf config-manager addrepo --from-repofile https://download.docker.com/linux/fedora/docker-ce.repo</code></pre>

<p>Infine installiamo docker</p>

<pre><code>sudo dnf install docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin</code></pre>

<p>Per avviare docker</p>

<pre><code>sudo systemctl enable --now docker</code></pre>

<h2>Avvio e confiurazione post installazione</h2>

<p>Per testare docker usare il comando</p>

<pre><code>sudo docker run hello-world</code></pre>

<p>Per eseguire docker senza specificare sudo seguire la seguente procedura</p>

<pre><code># aggiungere il gruppo docker
sudo groupadd docker

# aggiungere l'utente corrente al gruppo appena creato
sudo usermod -aG docker $USER</code></pre>

<p>Fare il logout e poi login. Dopo si può eseguire docker senza specificare sudo</p>

<pre><code>docker run hello-world</code></pre>

<h2>Comandi</h2>

<pre><code># Versione installata
docker version

# Informazioni sul sistema
docker info

# Aiuto per un comando
docker &lt;comando&gt; --help</code></pre>

<h3>Gestione delle immagini</h3>

<pre><code># Scaricare un'immagine
docker pull ubuntu:22.04

# Elencare le immagini locali
docker images

# Cercare immagini su Docker Hub
docker search nginx

# Rimuovere un'immagine
docker rmi ubuntu:22.04

# Rimuovere tutte le immagini non utilizzate
docker image prune -a</code></pre>

<h3>Gestione dei container</h3>

<pre><code># Avviare un container
docker run ubuntu:22.04

# Avviare in modalità interattiva
docker run -it ubuntu:22.04 bash

# Avviare in background (detached)
docker run -d nginx

# Avviare con nome personalizzato
docker run -d --name mio-nginx nginx

# Avviare con mapping delle porte (host:container)
docker run -d -p 8080:80 nginx

# Avviare con variabili d'ambiente
docker run -d -e MYSQL_ROOT_PASSWORD=secret mysql:8

# Elencare i container in esecuzione
docker ps

# Elencare tutti i container (anche fermi)
docker ps -a

# Fermare un container
docker stop mio-nginx

# Avviare un container fermo
docker start mio-nginx

# Riavviare un container
docker restart mio-nginx

# Rimuovere un container
docker rm mio-nginx

# Rimuovere un container in esecuzione (forzato)
docker rm -f mio-nginx

# Eseguire un comando in un container in esecuzione
docker exec -it mio-nginx bash

# Visualizzare i log
docker logs mio-nginx

# Seguire i log in tempo reale
docker logs -f mio-nginx</code></pre>

<h3>Volumi e bind mount</h3>

<p>I volumi permettono la persistenza dei dati al di fuori del ciclo di vita del container.</p>

<pre><code># Creare un volume
docker volume create mio-volume

# Elencare i volumi
docker volume ls

# Usare un volume in un container
docker run -d -v mio-volume:/var/lib/mysql mysql:8

# Bind mount (cartella locale → container)
docker run -d -v /percorso/locale:/percorso/container nginx

# Bind mount con sintassi --mount (più esplicita)
docker run -d \
  --mount type=bind,source=/percorso/locale,target=/percorso/container \
  nginx

# Rimuovere un volume
docker volume rm mio-volume

# Rimuovere i volumi non utilizzati
docker volume prune</code></pre>

<h3>Networking</h3>

<pre><code># Elencare le reti
docker network ls

# Creare una rete personalizzata
docker network create mia-rete

# Connettere un container a una rete
docker run -d --network mia-rete --name app mia-app

# Connettere un container in esecuzione a una rete
docker network connect mia-rete mio-nginx

# Disconnettere un container da una rete
docker network disconnect mia-rete mio-nginx

# Ispezionare una rete
docker network inspect mia-rete

# Rimuovere le reti non utilizzate
docker network prune</code></pre>

<h3>Docker Compose</h3>

<p>Docker Compose permette di gestire applicazioni multi-container tramite un file <code>docker-compose.yml</code>.</p>

<p>Esempio base: app web + database</p>

<pre><code># docker-compose.yml
services:
  db:
    image: postgres:15
    environment:
      POSTGRES_PASSWORD: secret
      POSTGRES_DB: myapp
    volumes:
      - db-data:/var/lib/postgresql/data

  web:
    image: nginx
    ports:
      - "8080:80"
    depends_on:
      - db

volumes:
  db-data:</code></pre>

<p>I comandi per la gestione docker compose sono</p>

<pre><code># Avviare tutti i servizi in background
docker compose up -d

# Avviare e ricostruire le immagini
docker compose up -d --build

# Fermare i servizi
docker compose down

# Fermare e rimuovere i volumi
docker compose down -v

# Vedere i log di tutti i servizi
docker compose logs -f

# Vedere i log di un servizio specifico
docker compose logs -f web

# Elencare i container del compose
docker compose ps

# Eseguire un comando in un servizio
docker compose exec web bash

# Scalare un servizio
docker compose up -d --scale web=3</code></pre>

<h3>Pulizia del sistema</h3>

<pre><code># Rimuovere container fermi, immagini non taggate, reti e cache build
docker system prune

# Rimuovere anche i volumi non utilizzati
docker system prune --volumes

# Rimuovere tutto (immagini, container, volumi, reti)
docker system prune -a --volumes

# Visualizzare l'utilizzo disco di Docker
docker system df</code></pre>

<h2>Lamp Docker</h2>
<p>In questo capitolo andiamo a creare un ambiente lamp su uan distribuzione Debian 13</p>
<p>L'ambiente avrà Apache, php 8.5, mariadb e phpmyadmin. Non verrà copiato niente all'interno dei container e verrà
condivisa una cartella <code>www</code> per la lettura e scrittura dei siti web</p>
<p>All'interno della cartella dbs è possibile salvare uno copia dei db presenti eseguendo lo script
<code>backup-dbs.sh</code></p>
<p>Cominciamo con la struttura del progetto che parte da una cartella <code>$HOME/Lamp</code></p>

<pre><code>$HOME/Lamp/
├── .env                    # USER_UID / USER_GID (da rigenerare in locale)
├── docker-compose.yml
├── backup-dbs.sh           # dump individuale dei DB
├── stop-lamp.sh            # backup + spegnimento (usare SEMPRE questo per spegnere)
├── apache/
│   ├── Dockerfile          # PHP 8.5 + Apache custom
│   ├── entrypoint.sh       # allinea UID/GID di www-data a quelli dell'host
│   └── php.ini-custom
├── www/                    # bind mount: qui vanno i tuoi progetti (sito1/, sito2/, ...)
└── dbs/                    # destinazione dei backup .sql</code></pre>

<p>Passsiamo ora alla creazione dei files</p>
<p>Specificatamente per debian 13 bisogna applicare questa fix a docker per poteer risolvere i dns</p>

<pre><code>sudo tee /etc/docker/daemon.json &gt; /dev/null &lt;&lt; 'EOF'
{ "dns": ["8.8.8.8", "1.1.1.1"] }
EOF

# riavviare docker
sudo systemctl restart docker</code></pre>

<p>Creiamo la struttura delle cartelle</p>

<pre><code>mkdir -p "$HOME/Lamp/apache" "$HOME/Lamp/www" "$HOME/Lamp/dbs"
cd "$HOME/Lamp"</code></pre>

<p>Creiamo il file <code>.env</code></p>

<pre><code>{
  echo "USER_UID=$(id -u)"
  echo "USER_GID=$(id -g)"
} &gt; "$HOME/Lamp/.env"</code></pre>

<p>Di seguito trovi le istruzioni per creare tutti i files necessari</p>

<p>File <code>docker-compose.yml</code></p>
<pre><code>cat &gt; "$HOME/Lamp/docker-compose.yml" &lt;&lt; 'EOF'
services:
  apache:
    build:
      context: ./apache
      dockerfile: Dockerfile
    container_name: lamp_apache
    restart: unless-stopped
    environment:
      USER_UID: ${USER_UID}
      USER_GID: ${USER_GID}
    ports:
      - "8001:80"
    volumes:
      - ./www:/var/www/html
    depends_on:
      - mariadb
    networks:
      - lamp_network

  mariadb:
    image: mariadb:latest
    container_name: lamp_mariadb
    restart: unless-stopped
    environment:
      MYSQL_ROOT_PASSWORD: root
    volumes:
      - mariadb_data:/var/lib/mysql
    networks:
      - lamp_network

  phpmyadmin:
    image: phpmyadmin:latest
    container_name: lamp_phpmyadmin
    restart: unless-stopped
    environment:
      PMA_HOST: mariadb
      PMA_PORT: 3306
      UPLOAD_LIMIT: 128M
    ports:
      - "8000:80"
    depends_on:
      - mariadb
    networks:
      - lamp_network

networks:
  lamp_network:
    driver: bridge

volumes:
  mariadb_data:
EOF</code></pre>

<p>File <code>apache/Dockerfile</code></p>
<pre><code>cat &gt; "$HOME/Lamp/apache/Dockerfile" &lt;&lt; 'EOF'
FROM php:8.5-apache

# --- Dipendenze di sistema per compilare le estensioni PHP ---
RUN apt-get update && apt-get install -y --no-install-recommends \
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
    default-mysql-client \
    && rm -rf /var/lib/apt/lists/*

# --- Configurazione ed installazione estensioni PHP ---
# Nota: ogni estensione viene compilata in un RUN separato, senza -j$(nproc)
# aggressivo. Compilare estensioni pesanti (es. intl/ICU) in parallelo con
# troppi job può esaurire la RAM disponibile durante la build (specie in
# VM/container con poche risorse), causando build incomplete e l'errore
# "cp: cannot stat 'modules/*'".
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp

RUN docker-php-ext-install -j1 pdo_mysql
RUN docker-php-ext-install -j1 mysqli
RUN docker-php-ext-install -j1 intl
RUN docker-php-ext-install -j1 zip
RUN docker-php-ext-install -j1 gd
RUN docker-php-ext-install -j1 exif
# NOTA: da PHP 8.5 OPcache è integrato nel core di PHP e non è più
# un'estensione separata da compilare: "docker-php-ext-install opcache"
# darebbe errore ("cp: cannot stat 'modules/*'"). È già presente e attiva
# di default; la configuriamo via php.ini-custom più sotto.
RUN docker-php-ext-install -j1 bcmath
RUN docker-php-ext-install -j1 soap
RUN docker-php-ext-install -j1 mbstring
RUN docker-php-ext-install -j1 xml

# Imagick (via PECL, non incluso in docker-php-ext-install)
RUN pecl install imagick && docker-php-ext-enable imagick

# --- Moduli Apache necessari per i permalink di WordPress e simili ---
RUN a2enmod rewrite headers expires

# --- php.ini ottimizzato per WordPress / CMS moderni ---
COPY php.ini-custom /usr/local/etc/php/conf.d/zz-custom.ini

# --- Entrypoint per allineare UID/GID di www-data a quelli dell'host ---
COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

WORKDIR /var/www/html

ENTRYPOINT ["entrypoint.sh"]
CMD ["apache2-foreground"]
EOF</code></pre>

<p>File <code>apache/php.ini-custom</code></p>
<pre><code>cat &gt; "$HOME/Lamp/apache/php.ini-custom" &lt;&lt; 'EOF'
memory_limit = 256M
upload_max_filesize = 128M
post_max_size = 128M
max_execution_time = 300
max_input_time = 300
max_input_vars = 3000

opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=8
opcache.max_accelerated_files=10000
opcache.revalidate_freq=2
opcache.validate_timestamps=1

display_errors = Off
log_errors = On
error_reporting = E_ALL & ~E_DEPRECATED & ~E_STRICT
EOF</code></pre>

<p>File <code>apache/entrypoint.sh</code></p>
<pre><code>cat &gt; "$HOME/Lamp/apache/entrypoint.sh" &lt;&lt; 'EOF'
#!/bin/bash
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

exec "$@"
EOF</code></pre>

<p>File <code>backup-dbs.sh</code></p>
<pre><code>cat &gt; "$HOME/Lamp/backup-dbs.sh" &lt;&lt; 'EOF'
#!/bin/bash
set -euo pipefail

LAMP_DIR="$HOME/Lamp"
BACKUP_DIR="$LAMP_DIR/dbs"
CONTAINER_NAME="lamp_mariadb"
MYSQL_ROOT_PASSWORD="root"
DATE=$(date +%Y%m%d_%H%M%S)

mkdir -p "$BACKUP_DIR"

if ! docker ps --format '{{.Names}}' | grep -q "^${CONTAINER_NAME}$"; then
    echo "[ERRORE] Il container ${CONTAINER_NAME} non è in esecuzione. Backup annullato."
    exit 1
fi

echo "== Recupero elenco database da ${CONTAINER_NAME} =="

DATABASES=$(docker exec "$CONTAINER_NAME" mariadb -uroot -p"${MYSQL_ROOT_PASSWORD}" -N -e "SHOW DATABASES;" \
    | grep -Ev "^(mysql|information_schema|performance_schema|sys)$" || true)

if [ -z "$DATABASES" ]; then
    echo "Nessun database utente trovato. Niente da salvare."
    exit 0
fi

COUNT=0
for DB in $DATABASES; do
    OUTFILE="${BACKUP_DIR}/${DB}_${DATE}.sql"
    echo "-&gt; Backup di '${DB}' in ${OUTFILE}"
    docker exec "$CONTAINER_NAME" mariadb-dump -uroot -p"${MYSQL_ROOT_PASSWORD}" --databases "$DB" &gt; "$OUTFILE"
    COUNT=$((COUNT+1))
done

echo "== Backup completato: ${COUNT} database salvati in ${BACKUP_DIR} =="
EOF</code></pre>

<p>File <code>stop-lamp.sh</code></p>
<pre><code>cat &gt; "$HOME/Lamp/stop-lamp.sh" &lt;&lt; 'EOF'
#!/bin/bash
set -euo pipefail

LAMP_DIR="$HOME/Lamp"
cd "$LAMP_DIR"

echo "== [1/2] Backup dei database prima dello spegnimento =="
"$LAMP_DIR/backup-dbs.sh"

echo "== [2/2] Spegnimento dell'ambiente LAMP =="
docker compose down

echo "== Ambiente LAMP spento. Backup disponibili in $LAMP_DIR/dbs =="
EOF</code></pre>

<p>Modifica i permessi di esecuzione dei seguenti files</p>
<pre><code>chmod +x "$HOME/Lamp/backup-dbs.sh" "$HOME/Lamp/stop-lamp.sh" "$HOME/Lamp/apache/entrypoint.sh"</code></pre>

<p>Per costruire i container e avviare il tutto</p>
<pre><code>cd "$HOME/Lamp"
docker compose build --no-cache
docker compose up -d</code></pre>

<p>Se si verificano dei problemi, per ricompilare tutto</p>
<pre><code>cd "$HOME/Lamp"
docker builder prune -f
docker compose build --no-cache
docker compose up -d</code></pre>


<p>Eseguendo il comando <code>docker ps</code> è possibile vedere se i container sono in esecuzione. Visitando i
seguenti
indirizzi abbiamo</p>

<ul>
  <li><code>http://localhost:8001</code> visualizzo i siti in <code>$HOME/Lamp/www/</code></li>
  <li><code>http://localhost:8000</code> accedo a phpMyAdmin (utente root, password root)</li>
</ul>

<p>Per finire una lista di comandi per uan gestione quotidiano dell'ambiente creato. Tutti questi comando devono essere 
	lanciati dentro la cartella <code>$HOME/Lamp</code></p>

<table>
	<tr>
		<td>Avviare</td>
		<td><code>docker compose up -d</code></td>
	</tr>
	<tr>
		<td>Spegnere senza backup</td>
		<td><code>docker compose stop</code></td>
	</tr>
	<tr>
		<td>Spegnere con backup automatico</td>
		<td><code>cd $HOME/Lamp && ./stop-lamp.sh</code></td>
	</tr>
	<tr>
		<td>Stato del container</td>
		<td><code>docker compose ps</code></td>
	</tr>
	<tr>
		<td>Log</td>
		<td>
			tutti i servizi: <code>docker compose logs -f</code><br />
			apache/php: <code>docker compose logs -f apache</code><br />
			mariadb: <code>docker compose logs -f mariadb</code>
		</td>
	</tr>
	<tr>
		<td>Shell </td>
		<td>
			Apache/PHP: <code>docker exec -it lamp_apache bash</code><br />
			MariaDB: <code>docker exec -it lamp_mariadb bash</code><br />
		</td>
	</tr>
	<tr>
		<td>Client MariaDB root</td>
		<td><code>docker exec -it lamp_mariadb mariadb -uroot -proot</code></td>
	</tr>
	<tr>
		<td>Backup manuale immediato</td>
		<td><code>./backup-dbs.sh</code></td>
	</tr>
	<tr>
		<td>Eseguire comandi </td>
		<td>
			PHP: <code>docker exec -it lamp_apache php -v</code><br />
			WPCLI: <code>docker exec -it lamp_apache wp --info --path=/var/www/html/sito1</code>
		</td>
	</tr>
</table>

<!-- <pre><code></code></pre> -->
