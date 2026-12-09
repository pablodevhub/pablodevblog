
<p>GPG è un'implementazione open source dello standard OpenPGP. Permette di:</p>

<ul>
<li>Cifrare e decifrare file con crittografia asimmetrica o simmetrica</li>
<li>Firmare digitalmente file e messaggi</li>
<li>Gestire un portachiavi di chiavi pubbliche e private</li>
</ul>

<h2>Installazione</h2>

<h3>Linux</h3>

<pre><code># Debian/Ubuntu
sudo apt update &amp;&amp; sudo apt install gnupg

# Fedora/RHEL
sudo dnf install gnupg2</code></pre>

<h3>Windows</h3>

<p>Scaricare e installare <a href="https://gpg4win.org/">Gpg4win</a> da gpg4win.org. Include GPG, Kleopatra 
(GUI) e i plugin per Outlook e Explorer. Al termine dell'installazione, gpg è 
disponibile dal prompt dei comandi o PowerShell.</p>

<p>Per verificare l'installazione</p>

<pre><code>gpg --version</code></pre>

<h2>Generare una Coppia di Chiavi</h2>

<pre><code>gpg --full-generate-key</code></pre>

<p>Il wizard chiede:</p>

<ol>
	<li>Tipo di chiave → scegli <code>(1) RSA and RSA</code></li>
	<li>Lunghezza → <code>4096</code></li>
	<li>Scadenza → <code>0</code> (nessuna scadenza) o un numero di giorni/anni</li>
	<li>Nome, email, commento</li>
	<li>Passphrase per proteggere la chiave privata</li>
</ol>

<h2>Gestire il Portachiavi</h2>

<p>Elencare le chiavi pubbliche</p>

<pre><code>gpg --list-keys</code></pre>

<p>Elencare le chiavi private</p>

<pre><code>gpg --list-secret-keys</code></pre>

<p>Per identificare l'ID di una chiave, l'output di <code>--list-keys</code> mostra righe come:</p>

<pre><code>pub   rsa4096 2024-01-15 [SC]
      A1B2C3D4E5F6A7B8C9D0E1F2A3B4C5D6E7F8A9B0
uid           [ultimate] Mario Rossi &lt;mario@example.com&gt;</code></pre>

<p>L'ID breve è gli ultimi 8 caratteri dell'impronta digitale, oppure si usa direttamente l'email.</p>

<h2>Esportare Chiavi</h2>

<p>Per esportare la chiave pubblica</p>

<pre><code># Formato testo (armored)
gpg --armor --export mario@example.com &gt; chiave-pubblica.asc

# Formato binario
gpg --export mario@example.com &gt; chiave-pubblica.gpg</code></pre>

<p>Per esportare la chiave privata</p>

<pre><code>gpg --armor --export-secret-keys mario@example.com &gt; chiave-privata.asc</code></pre>

<p>Per esportare il certificato di revoca, da generare subito dopo la creazione della chiave:</p>

<pre><code>gpg --gen-revoke mario@example.com &gt; revoca.asc</code></pre>

<h2>Importare Chiavi</h2>

<p>Importare una chiave pubblica (di un altro utente)</p>

<pre><code>gpg --import chiave-pubblica.asc</code></pre>

<p>Importare la propria chiave privata (es. su una nuova macchina)</p>

<pre><code>gpg --import chiave-privata.asc</code></pre>

<p>Per verificare e fidarsi di una chiave importata, dopo l'importazione, impostare il 
  livello di fiducia:</p>

<pre><code>gpg --edit-key mario@example.com</code></pre>

<p>Nel prompt interattivo:</p>

<pre><code>gpg&gt; trust
# Scegli il livello (5 = ultimate per le proprie chiavi)
gpg&gt; quit</code></pre>

<h2>Cifrare File</h2>

<p>Cifratura asimmetrica (per un destinatario specifico). Il destinatario deve avere la 
  propria chiave pubblica nel portachiavi.</p>

<pre><code>gpg --armor --encrypt --recipient destinatario@example.com file.txt</code></pre>

<p>Produce <code>file.txt.asc</code>. Per output binario (più compatto):</p>

<pre><code>gpg --encrypt --recipient destinatario@example.com file.txt</code></pre>

<p>Produce <code>file.txt.gpg</code>.</p>

<p>Per la cifratura per più destinatari</p>

<pre><code>gpg --armor --encrypt \
  --recipient alice@example.com \
  --recipient bob@example.com \
  file.txt</code></pre>

<p>Per la cifratura simmetrica (con password) non si richiedono chiavi: solo una passphrase.</p>

<pre><code>gpg --armor --symmetric file.txt</code></pre>

<p>Per cifrare e firmare contemporaneamente</p>

<pre><code>gpg --armor --encrypt --sign \
  --recipient destinatario@example.com \
  file.txt</code></pre>

<h2>Decifrare File</h2>

<pre><code>gpg --decrypt file.txt.asc &gt; file_decifrato.txt</code></pre>

<p>Oppure, per output diretto su file:</p>

<pre><code>gpg --output file_decifrato.txt --decrypt file.txt.gpg</code></pre>

<p>GPG richiede la passphrase della chiave privata del destinatario. Se il file era cifrato 
  simmetricamente, chiede la passphrase usata durante la cifratura.</p>

<h2>Firmare e Verificare File</h2>

<p>Firma separata (il file originale non viene modificato)</p>

<pre><code>gpg --armor --detach-sign file.txt
# Produce file.txt.asc</code></pre>

<p>Per verificare la firma</p>

<pre><code>gpg --verify file.txt.asc file.txt</code></pre>

<p>Per la firma inline (firma incorporata nel file)</p>

<pre><code>gpg --armor --clearsign file.txt
# Produce file.txt.asc con firma incorporata</code></pre>

<h2>Operazioni su Directory (Cifrare più file)</h2>

<p>GPG agisce su singoli file. Per cifrare una directory, prima comprimere:</p>

<pre><code># Linux
tar czf archivio.tar.gz ./cartella/
gpg --armor --encrypt --recipient mario@example.com archivio.tar.gz

# Decifrare e decomprimere
gpg --decrypt archivio.tar.gz.asc &gt; archivio.tar.gz
tar xzf archivio.tar.gz</code></pre>

<h2>Keyserver: Pubblicare e Cercare Chiavi</h2>

<p>Pubblicare la propria chiave pubblica</p>

<pre><code>gpg --keyserver keyserver.ubuntu.com --send-keys mario@example.com</code></pre>

<p>Cercare e scaricare la chiave di qualcuno</p>

<pre><code>gpg --keyserver keyserver.ubuntu.com --search-keys destinatario@example.com</code></pre>

<h2>Revocare una Chiave</h2>

<p>Se la chiave privata è compromessa:</p>

<pre><code>gpg --import revoca.asc
gpg --keyserver keyserver.ubuntu.com --send-keys mario@example.com</code></pre>
