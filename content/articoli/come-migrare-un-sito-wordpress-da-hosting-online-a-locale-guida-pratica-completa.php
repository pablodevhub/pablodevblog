
<h2>Prerequisiti</h2>

<p>Installa in locale uno stack <strong>Apache + PHP + MariaDB</strong>. Le opzioni più comuni su Windows:</p>

<ul>
    <li><a href="https://www.apachefriends.org/">XAMPP</a> → cartella web: C:\xampp\htdocs\</li>
    <li><a href="https://www.wampserver.com/">WampServer</a> → cartella web: C:\wamp64\www\</li>
    <li><a href="https://zampgui.pubcloud.net/">Zampgui</a></li>
    <li><a href="https://zamplite.pubcloud.net/">ZampLite</a></li>
</ul>

<h2>Backup dal server remoto</h2>

<h3>File WordPress</h3>

<p>Comprimi l'intera cartella WordPress dal pannello hosting o via SSH:</p>

<pre><code>tar -czf wordpress_backup.tar.gz /var/www/html/miosito/</code></pre>

<p>Scarica l'archivio in locale via FTP o dal file manager del pannello.</p>

<h3>Database</h3>

<p>Da phpMyAdmin remoto:</p>

<ol>
    <li>Seleziona il database WordPress</li>
    <li>Esporta → Metodo: Personalizzato</li>
    <li>Formato: SQL</li>
    <li>Spunta Aggiungi istruzione DROP TABLE</li>
    <li>Clicca Esegui</li>
</ol>

<p>Salva il file <code>.sql</code> in locale.</p>

<h2>Copia i file in locale</h2>

<p>Estrai l'archivio e copia la cartella nella directory web locale:</p>

<pre><code>C:\xampp\htdocs\miosito\</code></pre>

<h2>Crea il database locale</h2>

<p>Apri <code>http://localhost/phpmyadmin</code> e lancia questa query:</p>

<pre><code>CREATE DATABASE miosito_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;</code></pre>

<h2>Importa il database</h2>

<ol>
    <li>Seleziona <code>miosito_db</code> in phpMyAdmin</li>
    <li>Scheda Importa</li>
    <li>Scegli il file <strong>.sql</strong> esportato</li>
    <li>Clicca Esegui</li>
</ol>

<p>Non modificare il file <code>.sql</code> con find and replace prima dell'import. 
Gli URL vanno sostituiti dopo con uno strumento apposito (vedi punto 6).</p>

<h2>Modifica wp-config.php</h2>

<p>Apri <code>C:\xampp\htdocs\miosito\wp-config.php</code> e aggiorna:</p>

<pre><code>define( 'DB_NAME',     'miosito_db' );
define( 'DB_USER',     'root' );
define( 'DB_PASSWORD', '' );
define( 'DB_HOST',     'localhost' );

// Forza URL locale
define( 'WP_HOME',    'http://miosito.local' );
define( 'WP_SITEURL', 'http://miosito.local' );</code></pre>

<h2>Sostituisci gli URL nel database</h2>

<p>WordPress salva molti dati in formato serializzato PHP - un semplice 
    find & replace corrompe questi dati perché il contatore di lunghezza 
    della stringa non viene aggiornato.</p>

<p>Usa <strong>Search Replace DB</strong>:</p>

<ol>
<li>Scarica lo script da <a
href="https://github.com/interconnectit/Search-Replace-DB">github.com/interconnectit/Search-Replace-DB</a></li>
<li>Copia la cartella in <code>C:\xampp\htdocs\miosito\</code></li>
<li>Apri nel browser: <code>http://miosito.local/Search-Replace-DB-master/</code></li>
<li>Compila i campi:
<ul>
<li>Search for: <code>https://www.miosito.com</code></li>
<li>Replace with: <code>http://miosito.local</code></li>
</ul>
</li>
<li>Clicca <strong>Dry Run</strong> per anteprima, poi <strong>Live Run</strong></li>
<li><strong>Elimina la cartella</strong> di Search Replace DB dal server al termine</li>
</ol>

<p>In alternativa, se hai WP-CLI installato:</p>

<pre><code>wp search-replace 'https://www.miosito.com' 'http://miosito.local' --all-tables</code></pre>

<h2>Configura il Virtual Host Apache</h2>

<p>Apri <code>C:\xampp\apache\conf\extra\httpd-vhosts.conf</code> e aggiungi:</p>

<pre><code>&lt;VirtualHost *:80&gt;
    ServerName miosito.local
    ServerAlias www.miosito.local
    DocumentRoot "C:/xampp/htdocs/miosito"
    &lt;Directory "C:/xampp/htdocs/miosito"&gt;
        AllowOverride All
        Require all granted
    &lt;/Directory&gt;
&lt;/VirtualHost&gt;</code></pre>

<p>Riavvia Apache dal pannello XAMPP.</p>

<h2>Punta il dominio alla macchina locale</h2>

<p>Apri il file <code>C:\Windows\System32\drivers\etc\hosts</code> come Amministratore e aggiungi:</p>

<pre><code>127.0.0.1   miosito.local
127.0.0.1   www.miosito.local</code></pre>

<p>Se vuoi evitare la modifica del file hosts e far risolvere il dominio solo da un browser specifico, usa il flag di
avvio:</p>

<pre><code>chrome.exe --host-resolver-rules="MAP miosito.local 127.0.0.1"</code></pre>

<h2>Verifica finale</h2>

<p>Apri <code>http://miosito.local</code> nel browser. Se il sito non carica:</p>

<p>Schermata bianca o errore 500 → controlla <code>wp-config.php</code>, credenziali DB e log Apache:</p>

<pre><code>C:\xampp\apache\logs\error.log</code></pre>

<p>Immagini o link rotti → la sostituzione URL non è completa, ripeti il punto 6.</p>

<p>Errore "Too many redirects" → aggiungi in <code>wp-config.php</code>:</p>

<pre><code>define('FORCE_SSL_ADMIN', false);
$_SERVER['HTTPS'] = 'off';</code></pre>

<p>Loop di login → svuota i cookie del browser o aggiungi in <code>wp-config.php</code>:</p>

<pre><code>define('COOKIE_DOMAIN', 'miosito.local');</code></pre>

<h2>Reset password admin (se necessario)</h2>

<p>Da phpMyAdmin, scheda SQL:</p>

<pre><code>UPDATE wp_users
SET user_pass = MD5('nuova_password')
WHERE ID = 1;

-- Invalida le sessioni attive
UPDATE wp_usermeta
SET meta_value = ''
WHERE user_id = 1 AND meta_key = 'session_tokens';</code></pre>

<p>WordPress riconoscerà l'hash MD5 e lo aggiornerà al formato sicuro al primo login.</p>

<h2>Riepilogo dei passaggi</h2>

<table class="table" style="border-collapse:collapse;border:solid 1px #white;">
<tr>
<td>#</td>
<td>Operazione</td>
<td>Strumento</td>
</tr>
<tr>
<td>1</td>
<td>Backup file e DB remoto</td>
<td>FTP / phpMyAdmin</td>
</tr>
<tr>
<td>2</td>
<td>Copia file in locale</td>
<td>Explorer / terminale</td>
</tr>
<tr>
<td>3</td>
<td>Crea DB locale</td>
<td>phpMyAdmin</td>
</tr>
<tr>
<td>4</td>
<td>Importa .sql</td>
<td>phpMyAdmin</td>
</tr>
<tr>
<td>5</td>
<td>Aggiorna wp-config.php</td>
<td>Editor di testo</td>
</tr>
<tr>
<td>6</td>
<td>Sostituisci URL</td>
<td>Search Replace DB / WP-CLI</td>
</tr>
<tr>
<td>7</td>
<td>Configura Virtual Host</td>
<td>httpd-vhosts.conf</td>
</tr>
<tr>
<td>8</td>
<td>Modifica file hosts</td>
<td>Notepad come Admin</td>
</tr>
<tr>
<td>9</td>
<td>Test e debug</td>
<td>Browser / log Apache</td>
</tr>
</table>
