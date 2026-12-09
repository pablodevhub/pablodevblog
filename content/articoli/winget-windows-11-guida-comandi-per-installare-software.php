
<h2>Cos'è Winget</h2>
<p>Winget, acronimo di Windows Package Manager, è lo strumento a riga di comando integrato in Windows 11 per cercare,
installare, aggiornare, configurare e rimuovere applicazioni. Funziona in modo simile ai gestori di pacchetti dei
sistemi Linux, come <code>apt</code> su Debian o <code>yum</code> su Red Hat: automatizza operazioni che altrimenti
richiederebbero il download manuale di ogni installer dal sito del produttore.</p>
<p>Winget fa parte del componente <strong>App Installer</strong>, distribuito e aggiornato tramite Microsoft Store, ed è
disponibile su Windows 11, sulle versioni recenti di Windows 10 e su Windows Server 2025.</p>

<h2>Requisiti e installazione</h2>
<p>Su Windows 11 Winget è preinstallato. Se il comando non risulta disponibile, è possibile che App Installer non si sia
ancora registrato: basta aprire PowerShell ed eseguire il comando seguente.</p>
<pre><code>Add-AppxPackage -RegisterByFamilyName -MainPackage Microsoft.DesktopAppInstaller_8wekyb3d8bbwe</code></pre>
<p>In alternativa, App Installer può essere scaricato direttamente dal Microsoft Store. Chi desidera le funzionalità più
recenti può installare la versione preview scaricandola dalla pagina release del progetto su GitHub, oppure iscrivendosi
al Windows Insider Program nei canali Canary o Dev.</p>

<h3>Dove eseguire i comandi</h3>
<p>Winget può essere usato indifferentemente da <strong>Prompt dei comandi</strong>, <strong>PowerShell</strong> o
<strong>Windows Terminal</strong>: la sintassi dei comandi non cambia tra un ambiente e l'altro. Va inoltre considerato
il livello di privilegi: se un'applicazione richiede l'elevazione, avviando Winget da un terminale non amministrativo
comparirà una richiesta UAC; da un terminale eseguito come amministratore l'installazione procede senza prompt, quindi è
bene lanciarlo in questa modalità solo con pacchetti di cui ci si fida.</p>

<h2>Comandi di base</h2>

<h3>Cercare un'applicazione</h3>
<p>Il comando <code>search</code> restituisce l'elenco dei pacchetti che corrispondono al termine cercato, con relativo
ID univoco.</p>
<pre><code>winget search vlc</code></pre>

<h3>Installare un'applicazione</h3>
<p>Una volta individuato il pacchetto, l'installazione avviene con <code>install</code>.</p>
<pre><code>winget install VLC</code></pre>
<p>Quando il nome dell'app è ambiguo (ad esempio per applicazioni con più varianti o edizioni Beta), è consigliabile
specificare l'ID esatto restituito dalla ricerca, per evitare di installare la versione sbagliata.</p>
<pre><code>winget install --id Google.Chrome</code></pre>

<h3>Visualizzare i dettagli di un pacchetto</h3>
<pre><code>winget show VLC</code></pre>

<h3>Elencare i pacchetti installati</h3>
<pre><code>winget list</code></pre>

<h3>Aggiornare le applicazioni</h3>
<p>Per vedere quali applicazioni hanno un aggiornamento disponibile:</p>
<pre><code>winget upgrade</code></pre>
<p>Per aggiornare una singola applicazione:</p>
<pre><code>winget upgrade VLC</code></pre>
<p>Per aggiornare tutte le applicazioni in un'unica operazione:</p>
<pre><code>winget upgrade --all</code></pre>
<p>Il flag <code>--all</code> da solo può non essere sufficiente, perché alcuni pacchetti installati manualmente o non
perfettamente indicizzati non vengono riconosciuti con certezza. In questi casi conviene forzare il controllo anche
sulle versioni non determinabili con il flag <code>--include-unknown</code>.</p>
<pre><code>winget upgrade --all --include-unknown</code></pre>

<h3>Disinstallare un'applicazione</h3>
<pre><code>winget uninstall VLC</code></pre>

<h2>Altri comandi utili</h2>
<p>Oltre ai comandi di base, Winget mette a disposizione diverse funzioni per la diagnostica e la gestione delle
sorgenti.</p>
<table>
<tr><td><code>winget --help</code></td><td>Mostra l'elenco completo dei comandi disponibili</td></tr>
<tr><td><code>winget info</code></td><td>Mostra informazioni sul sistema e sulla configurazione di Winget</td></tr>
<tr><td><code>winget hash --file [percorso]</code></td><td>Genera l'hash SHA256 di un installer</td></tr>
<tr><td><code>winget source list</code></td><td>Elenca le sorgenti dei pacchetti configurate</td></tr>
<tr><td><code>winget pin list</code></td><td>Mostra i pacchetti esclusi dagli aggiornamenti</td></tr>
</table>

<h2>Esportare e importare la configurazione</h2>
<p>Una delle funzioni più pratiche di Winget è la possibilità di generare un manifesto JSON con l'elenco delle
applicazioni installate, comprensivo di ID e versioni. È utile per replicare lo stesso set di software su una nuova
macchina o per un ripristino dopo una formattazione.</p>
<p>Per esportare l'elenco dei pacchetti:</p>
<pre><code>winget export -o C:\Backup\winget-packages.json</code></pre>
<p>Per reinstallare tutte le applicazioni elencate nel file su un altro sistema:</p>
<pre><code>winget import -i C:\Backup\winget-packages.json --accept-package-agreements</code></pre>
<p>Il flag <code>--accept-package-agreements</code> è importante in scenari automatizzati, perché evita le richieste
interattive di accettazione delle licenze durante l'esecuzione.</p>

<h2>Bloccare la versione di un pacchetto (pin)</h2>
<p>In alcuni contesti è preferibile non aggiornare automaticamente un'applicazione, ad esempio per evitare
incompatibilità con altri strumenti. Il comando <code>pin</code> permette di bloccare un pacchetto a una versione
specifica, escludendolo dal comando <code>upgrade --all</code>.</p>
<pre><code>winget pin add --id 7zip.7zip</code></pre>
<p>Per rimuovere il blocco:</p>
<pre><code>winget pin remove --id 7zip.7zip</code></pre>

<h2>Automatizzare le installazioni con uno script</h2>
<p>Quando serve installare o aggiornare più applicazioni in sequenza, è possibile scrivere un semplice script PowerShell
che itera su un elenco di pacchetti.</p>
<pre><code>$applicazioni = @("VLC", "GoogleChrome", "7zip")

foreach ($app in $applicazioni) {
    winget install $app --accept-package-agreements --accept-source-agreements
}

Write-Host "Installazione completata"</code></pre>
<p>I due flag di accettazione automatica sono necessari per eseguire lo script senza interazione manuale, ad esempio
durante la configurazione di una nuova postazione.</p>

<h2>Gestire sorgenti e repository</h2>
<p>Di default Winget interroga due sorgenti: il Microsoft Store e il repository comunitario <code>winget</code>. Per
aggiungere un repository personalizzato, ad esempio in ambito aziendale:</p>
<pre><code>winget source add --name MioRepo --arg https://mio.repo.privato/</code></pre>
<p>Per rimuovere una sorgente:</p>
<pre><code>winget source remove MioRepo</code></pre>
<p>Se si riscontrano pacchetti non trovati o errori di hash, può essere utile forzare il reset delle sorgenti per
scaricare un indice aggiornato.</p>
<pre><code>winget source reset --force</code></pre>

<h2>Formati di installer supportati</h2>
<p>Winget non si limita ai classici .exe e .msi: supporta anche ZIP, INNO, NULLSOFT, WIX, APPX, MSIX, BURN, PORTABLE e
FONT, coprendo la maggior parte dei formati usati dai produttori di software per Windows.</p>

<h2>Risoluzione dei problemi</h2>
<p>Se il comando <code>winget</code> non viene riconosciuto, il problema più comune riguarda la variabile PATH o una
versione di App Installer non aggiornata. Per approfondire un errore specifico, è possibile consultare i log
direttamente da terminale.</p>
<pre><code>winget --info</code></pre>
<p>Per problemi più articolati, la documentazione ufficiale di Microsoft e la sezione issue del repository GitHub di
Winget raccolgono le soluzioni ai problemi più comuni.</p>
