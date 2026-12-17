
<h2>Cos'è Docker Sandboxes</h2>
<p>Docker Sandboxes è una funzionalità che permette di eseguire agenti di coding AI, come Claude Code, 
    Codex o Gemini CLI, all'interno di microVM isolate. Ogni sandbox ottiene un proprio daemon Docker,
     un proprio filesystem e una propria rete: l'agente può quindi creare container, installare 
     pacchetti e modificare file senza toccare il sistema host.</p>
<p>Lo strumento con cui si interagisce con questa funzionalità è la CLI <code>sbx</code>. 
Non è richiesta l'installazione di Docker Desktop per utilizzarla.</p>

<h2>Prerequisiti</h2>
<p>I requisiti variano in base al sistema operativo.</p>
<ul>
<li>macOS Sonoma (versione 14) o successiva, con chip Apple silicon</li>
<li>Windows 11 a 64 bit (Intel o AMD), con Windows Hypervisor Platform abilitato</li>
<li>Linux Ubuntu 24.04 o successivo a 64 bit, con virtualizzazione hardware KVM abilitata</li>
</ul>
<p>Su Windows, per abilitare l'hypervisor è necessario eseguire questo comando da PowerShell come amministratore.</p>
<pre><code>Enable-WindowsOptionalFeature -Online -FeatureName HypervisorPlatform -All</code></pre>
<p>Su Linux è necessario verificare che KVM sia disponibile e aggiungere il proprio utente al gruppo
<code>kvm</code>.</p>
<pre><code>lsmod | grep kvm
sudo usermod -aG kvm $USER
newgrp kvm</code></pre>
<p>Serve inoltre una chiave API o un metodo di autenticazione per il provider del modello 
	che si intende usare (Anthropic, OpenAI, Google e altri).</p>

<h2>Installazione e accesso</h2>
<p>L'installazione della CLI cambia a seconda del sistema operativo.</p>
<h3>macOS</h3>
<pre><code>brew install docker/tap/sbx
sbx login</code></pre>
<h3>Windows</h3>
<pre><code>winget install -h Docker.sbx
sbx login</code></pre>
<h3>Linux (Ubuntu)</h3>
<pre><code>curl -fsSL https://get.docker.com | sudo REPO_ONLY=1 sh
sudo apt-get install docker-sbx
sbx login</code></pre>
<p>Il comando <code>sbx login</code> apre il browser per l'autenticazione OAuth con Docker. 
Al primo accesso viene chiesto di scegliere una policy di rete predefinita per le sandbox.</p>
<table>
<tr><td><strong>Policy</strong></td><td><strong>Comportamento</strong></td></tr>
<tr><td>Open</td><td>Tutto il traffico di rete è consentito, nessuna restrizione</td></tr>
<tr><td>Balanced</td><td>Blocco predefinito, con i principali servizi di sviluppo consentiti</td></tr>
<tr><td>Locked Down</td><td>Tutto il traffico è bloccato finché non viene autorizzato esplicitamente</td></tr>
</table>
<p><strong>Balanced</strong> è un buon punto di partenza: consente il traffico verso i servizi 
di sviluppo più comuni bloccando il resto. Le singole regole possono essere modificate in seguito.</p>

<h2>Agent supportati</h2>
<p>Docker Sandboxes esegue nativamente questi agent. Il comando indicato crea ed avvia una 
	sandbox nella cartella corrente con l'agent scelto.</p>
<table>
<tr><td><strong>Agent</strong></td><td><strong>Comando</strong></td><td><strong>Sito ufficiale</strong></td></tr>
<tr><td>Claude Code</td><td><code>sbx run claude</code></td><td>claude.com/product/claude-code</td></tr>
<tr><td>Codex</td><td><code>sbx run codex</code></td><td>developers.openai.com/codex/cli</td></tr>
<tr><td>Copilot CLI</td><td><code>sbx run copilot</code></td><td>docs.github.com/copilot/how-tos/copilot-cli</td></tr>
<tr><td>Cursor</td><td><code>sbx run cursor</code></td><td>cursor.com</td></tr>
<tr><td>Droid</td><td><code>sbx run droid</code></td><td>factory.ai</td></tr>
<tr><td>Gemini CLI</td><td><code>sbx run gemini</code></td><td>github.com/google-gemini/gemini-cli</td></tr>
<tr><td>Kiro</td><td><code>sbx run kiro</code></td><td>kiro.dev</td></tr>
<tr><td>OpenCode</td><td><code>sbx run opencode</code></td><td>opencode.ai</td></tr>
<tr><td>Docker Agent</td><td><code>sbx run docker-agent</code></td><td>docs.docker.com/ai/sandboxes/agents</td></tr>
<tr><td>Shell (nessun agent)</td><td><code>sbx run shell</code></td><td>—</td></tr>
</table>
<p><code>shell</code> è un caso speciale: avvia una sandbox senza alcun agent preinstallato, 
utile per esplorazione manuale, test o per installare un agent non presente in questa lista, 
come descritto più avanti nell'articolo.</p>

<h2>Autenticare l'agente</h2>
<p>Ogni agent necessita di credenziali per il proprio provider di modelli. Per Claude Code 
	con un abbonamento Claude (Max, Team o Enterprise) non serve alcuna configurazione 
	preventiva: si usa il comando <code>/login</code> direttamente dentro la sandbox per 
	autenticarsi via OAuth.</p>
<p>Per gli agent che usano chiavi API, la chiave va salvata prima di avviare la sandbox.</p>
<pre><code>sbx secret set -g anthropic</code></pre>
<p>Il comando chiede il valore del secret e lo salva nel keychain del sistema operativo. 
	Un proxy sull'host inietta la chiave nelle richieste in uscita, così non è mai 
	esposta dentro la sandbox.</p>
<p>Per dare all'agent accesso a GitHub, ad esempio per creare pull request.</p>
<pre><code>sbx secret set -g github -t "$(gh auth token)"</code></pre>

<h2>Avviare la prima sandbox</h2>
<p>Ci si posiziona nella cartella del progetto e si avvia un agent con <code>sbx run</code>.</p>
<pre><code>cd ~/my-project
sbx run --name my-sandbox claude</code></pre>
<p>Il primo avvio richiede più tempo perché l'immagine dell'agent viene scaricata; gli 
	avvii successivi riutilizzano la cache.</p>
<p>Per verificare le sandbox attive in qualsiasi momento.</p>
<pre><code>sbx ls</code></pre>
<p>Lanciando <code>sbx</code> senza argomenti si apre una dashboard interattiva da terminale, 
con lo stato delle sandbox, l'uso di CPU e memoria, e i controlli per la gestione della rete.</p>

<h2>Gestione delle sandbox</h2>
<p>Una sandbox è una VM persistente: continua a esistere anche dopo che l'agent si è 
	fermato o che il terminale è stato chiuso, finché non viene rimossa esplicitamente. 
	Questa sezione riassume tutte le operazioni comuni.</p>

<h3>Entrare nella console bash della VM</h3>
<p>Per ottenere una shell bash reale dentro una sandbox, indipendentemente dall'agent 
	con cui è stata creata.</p>
<pre><code>sbx exec -it my-sandbox bash</code></pre>
<p>Questo comando funziona anche se la sandbox è stata creata con <code>shell</code> e 
non ha alcun agent installato.</p>

<h3>Entrare nell'agent a partire dalla console bash</h3>
<p>Una volta dentro la shell bash della sandbox, si lancia l'agent semplicemente digitando 
	il nome del suo comando.</p>
<pre><code>claude
codex
opencode</code></pre>
<p>Sostituire con il comando corrispondente all'agent installato in quella sandbox 
	(vedi la tabella degli agent supportati).</p>

<h3>Uscire dall'agent e tornare alla console bash</h3>
<p>Dentro l'interfaccia interattiva dell'agent, premere <strong>Ctrl+C</strong> due volte, 
oppure usare il comando di uscita specifico dell'agent (ad esempio <code>/exit</code> 
per Claude Code). Si torna così al prompt bash della sandbox, senza fermare la sandbox 
stessa.</p>

<h3>Rientrare nella sandbox se il terminale è stato chiuso</h3>
<p>Se la finestra del terminale viene chiusa, la sandbox continua a girare in background: 
	non viene fermata né cancellata. Per rientrare ci sono due strade.</p>
<p>Rientrare direttamente nell'agent con cui la sandbox era stata avviata.</p>
<pre><code>sbx run --name my-sandbox</code></pre>
<p>Oppure entrare nella shell bash e lanciare l'agent manualmente da lì.</p>
<pre><code>sbx exec -it my-sandbox bash
claude</code></pre>
<p>Per verificare prima quali sandbox esistono e il loro stato (in esecuzione o fermate).</p>
<pre><code>sbx ls</code></pre>

<h3>Fermare e riavviare una sandbox</h3>
<p>Per fermare una sandbox senza eliminarla, liberando le risorse della VM.</p>
<pre><code>sbx stop my-sandbox</code></pre>
<p>Non esiste un comando <code>start</code> separato: per riavviarla si usa di nuovo 
<code>sbx run</code> puntando allo stesso nome. Tutto ciò che è stato installato o 
configurato in precedenza viene mantenuto, comprese le variabili scritte 
in <code>/etc/sandbox-persistent.sh</code>.</p>
<pre><code>sbx run --name my-sandbox claude</code></pre>

<h3>Eliminare una sandbox</h3>
<p>Quando non serve più, la si rimuove per liberare spazio su disco.</p>
<pre><code>sbx rm my-sandbox</code></pre>
<p>La rimozione elimina tutto ciò che la sandbox contiene: pacchetti installati, 
	immagini Docker interne e variabili configurate. A quel punto va ricreata da 
	zero. I file sulla working tree dell'host non vengono toccati.</p>

<h3>Gestione specifica: Claude Code</h3>
<p>Creazione ed avvio.</p>
<pre><code>sbx run --name claude-1 claude</code></pre>
<p>Entrare nella console bash e poi avviare Claude Code manualmente.</p>
<pre><code>sbx exec -it claude-1 bash
claude</code></pre>
<p>Uscire dall'interfaccia di Claude Code: <strong>Ctrl+C</strong> due volte, oppure <code>/exit</code>.</p>
<p>Rientrare dopo aver chiuso il terminale.</p>
<pre><code>sbx run --name claude-1</code></pre>

<h3>Gestione specifica: Codex</h3>
<p>Creazione ed avvio.</p>
<pre><code>sbx run --name codex-1 codex</code></pre>
<p>Entrare nella console bash e poi avviare Codex manualmente.</p>
<pre><code>sbx exec -it codex-1 bash
codex</code></pre>
<p>Uscire dall'interfaccia di Codex: <strong>Ctrl+C</strong> due volte, oppure <code>/quit</code>.</p>
<p>Rientrare dopo aver chiuso il terminale.</p>
<pre><code>sbx run --name codex-1</code></pre>

<h3>Gestione specifica: OpenCode</h3>
<p>Creazione ed avvio.</p>
<pre><code>sbx run --name opencode-1 opencode</code></pre>
<p>Entrare nella console bash e poi avviare OpenCode manualmente.</p>
<pre><code>sbx exec -it opencode-1 bash
opencode</code></pre>
<p>Uscire dall'interfaccia di OpenCode: <strong>Ctrl+C</strong> due volte, oppure <code>/exit</code>.</p>
<p>Rientrare dopo aver chiuso il terminale.</p>
<pre><code>sbx run --name opencode-1</code></pre>

<h2>Modalità diretta e clone mode</h2>
<p>Quando la cartella di lavoro è un repository Git, ci sono due modi per condividerla 
	con la sandbox.</p>
<p>In <strong>modalità diretta</strong> (predefinita), l'agent ha accesso in lettura 
e scrittura alla working tree e le modifiche appaiono immediatamente sull'host.</p>
<p>In <strong>clone mode</strong>, l'agent lavora su un clone Git privato dentro la 
microVM, mentre il repository host viene montato in sola lettura. La sandbox espone 
il proprio clone come remote Git sull'host, con nome <code>sandbox-&lt;nome-sandbox&gt;</code>.</p>
<pre><code>sbx rm my-sandbox
sbx run --clone --name my-sandbox claude</code></pre>
<p>Le modifiche dell'agent si recuperano come da un qualsiasi altro remote Git.</p>
<pre><code>git fetch sandbox-my-sandbox
git log sandbox-my-sandbox/main
git diff main..sandbox-my-sandbox/main</code></pre>
<p>Per creare una pull request a partire dal lavoro dell'agent.</p>
<pre><code>git checkout -b my-feature sandbox-my-sandbox/main
git push -u origin my-feature
gh pr create</code></pre>
<p>La clone mode è particolarmente utile quando si eseguono più agent sullo stesso 
	repository in parallelo, poiché ognuno lavora nel proprio clone isolato senza 
	interferire con la working tree host.</p>

<h2>Gestione della rete</h2>
<p>La policy di rete stabilisce cosa la sandbox può raggiungere. Se un agent non riesce 
	a connettersi a un servizio, è probabile che la policy lo blocchi.</p>
<p>Per verificare le regole attive.</p>
<pre><code>sbx policy ls</code></pre>
<p>Per consentire l'accesso a un host specifico.</p>
<pre><code>sbx policy allow network registry.npmjs.org</code></pre>
<p>Con la policy <strong>Locked Down</strong>, anche l'API del provider del modello è 
bloccata finché non viene autorizzata esplicitamente. Con <strong>Balanced</strong>, 
i servizi di sviluppo più comuni sono consentiti di default.</p>

<h2>Esporre un servizio della sandbox</h2>
<p>Le sandbox sono isolate a livello di rete: il browser o i tool locali sull'host non 
	possono raggiungere un server in esecuzione al loro interno per impostazione predefinita. 
	Si utilizza <code>sbx ports</code> per inoltrare il traffico dall'host verso la sandbox.</p>
<pre><code>sbx ports my-sandbox --publish 8080:3000
open http://localhost:8080</code></pre>
<p>Perché il servizio sia raggiungibile, deve essere in ascolto su tutte le interfacce dentro 
	la sandbox (<code>0.0.0.0</code> per IPv4), non solo su <code>127.0.0.1</code>. 
	La maggior parte dei dev server richiede un flag come <code>--host 0.0.0.0</code> 
	per questo comportamento.</p>
<p>Per interrompere l'inoltro di una porta.</p>
<pre><code>sbx ports my-sandbox --unpublish 8080:3000</code></pre>

<h2>Raggiungere servizi dell'host dalla sandbox</h2>
<p>I servizi in esecuzione sull'host sono raggiungibili dall'interno di una sandbox tramite 
	l'hostname <code>host.docker.internal</code>, al posto di <code>127.0.0.1</code> o 
	dell'indirizzo IP locale della macchina.</p>
<p>Poiché il proxy della sandbox traduce questo hostname in <code>localhost</code>, è necessario 
aggiungere l'indirizzo con la porta specifica alla policy di rete.</p>
<pre><code>sbx policy allow network localhost:11434
curl http://host.docker.internal:11434</code></pre>

<h2>Copiare file tra host e sandbox</h2>
<p>Per copiare file o cartelle che non fanno parte di una workspace montata, come output 
	generati, log o file di setup, si usa <code>sbx cp</code>.</p>
<pre><code>sbx cp ./config.json my-sandbox:/home/user/
sbx cp my-sandbox:/home/user/output.log ./
sbx cp ./src/ my-sandbox:/home/user/src</code></pre>

<h2>Workspace multiple</h2>
<p>È possibile montare cartelle aggiuntive in una sandbox oltre alla workspace principale. 
	Il primo percorso indicato è la workspace primaria, mentre le altre vengono montate 
	direttamente. Aggiungendo <code>:ro</code> si monta una cartella in sola lettura.</p>
<pre><code>sbx run claude ~/project-a ~/shared-libs:ro ~/docs:ro</code></pre>

<h2>Installare un agent non supportato (esempio: Pi Coding Agent)</h2>
<p>Non tutti gli agent sono presenti nella lista nativa. Un esempio è 
	<strong>Pi Coding Agent</strong>, un agent da terminale open source disponibile 
	su pi.dev. Ci sono due modi per farlo girare in una sandbox.</p>

<h3>Metodo rapido: installazione manuale in una sandbox shell</h3>
<p><code>shell</code> avvia una sandbox pulita senza alcun agent preinstallato: da lì 
si installa Pi manualmente.</p>
<pre><code>sbx run shell --name pi-sandbox</code></pre>
<p>Dentro la sandbox.</p>
<pre><code>curl -fsSL https://pi.dev/install.sh | sh
pi</code></pre>
<p>Se lo script di installazione o Pi vengono bloccati dalla policy di rete, va consentito il dominio necessario.</p>
<pre><code>sbx policy allow network pi.dev</code></pre>
<p>Il limite di questo approccio è che ogni volta che la sandbox viene ricreata, Pi va reinstallato da zero.</p>

<h3>Metodo persistente: un kit custom</h3>
<p>Per non reinstallare l'agent a ogni avvio, si può definire un <strong>kit</strong>: un 
file di specifica dichiarativo che estende un template esistente 
(in questo caso <code>shell</code>) con passi di installazione eseguiti alla creazione 
della sandbox.</p>
<pre><code>schemaVersion: "1"
kind: sandbox
name: pi-sandbox
sandbox:
  image: "docker/sandbox-templates:shell-docker"
entrypoint:
  run: ["pi"]
commands:
  install:
    - command: "curl -fsSL https://pi.dev/install.sh -o /tmp/pi-install.sh && sh /tmp/pi-install.sh"</code></pre>
<p>Si scarica prima lo script e poi lo si esegue, invece di usare <code>curl | sh</code> direttamente: 
se il download viene bloccato dalla rete, in questo modo il passaggio di installazione fallisce 
visibilmente invece di segnalare un falso successo.</p>
<p>Si avvia la sandbox indicando il kit con <code>--kit</code>.</p>
<pre><code>sbx run pi-sandbox --kit ./pi-sandbox/</code></pre>
<p>Questo dà una sandbox riutilizzabile con Pi già pronto a ogni creazione, senza reinstallarlo 
	manualmente.</p>

<h3>Preinstallare strumenti di sviluppo (PHP, Composer, ecc.)</h3>
<p>Lo stesso meccanismo dei kit permette di preinstallare qualsiasi programma di cui l'agent 
	avrà bisogno per eseguire comandi, come PHP e Composer, così da non doverli installare 
	al volo durante la sessione di lavoro.</p>
<pre><code>schemaVersion: "1"
kind: sandbox
name: php-agent
sandbox:
  image: "docker/sandbox-templates:claude-code-docker"
commands:
  install:
    - command: "apt-get update && apt-get install -y php-cli php-mbstring php-xml unzip"
      user: "root"
    - command: "curl -fsSL https://getcomposer.org/installer -o /tmp/composer-setup.php && php /tmp/composer-setup.php --install-dir=/usr/local/bin --filename=composer"
      user: "root"</code></pre>
<p>Alcuni domini usati dagli installer, come <code>getcomposer.org</code> o i repository 
<code>archive.ubuntu.com</code> e <code>security.ubuntu.com</code> per <code>apt-get</code>, 
potrebbero non essere già consentiti dalla policy di rete e vanno aggiunti esplicitamente.</p>
<pre><code>sbx policy allow network getcomposer.org
sbx policy allow network archive.ubuntu.com
sbx policy allow network security.ubuntu.com</code></pre>
<p>Si avvia poi la sandbox con il kit, usando come base l'agent che si preferisce, 
	ad esempio Claude Code.</p>
<pre><code>sbx run php-agent --kit ./php-agent/ claude</code></pre>
<p>Da quel momento l'agent trova <code>php</code> e <code>composer</code> già disponibili 
nel <code>PATH</code>, senza doverli installare durante la sessione.</p>

<h2>Usare Claude Code con un provider API alternativo</h2>
<p>Claude Code non richiede necessariamente un account Claude: può essere puntato verso 
	qualsiasi endpoint compatibile con il formato dell'API Anthropic, come un gateway o 
	un provider terzo (ad esempio un endpoint del tipo <code>https://api.synterolink.com</code>). 
	In questo caso non si usa <code>sbx secret set anthropic</code>, perché quel meccanismo 
	inietta una chiave reale solo nelle richieste dirette verso <code>api.anthropic.com</code>: 
	un endpoint diverso va configurato come variabile d'ambiente personalizzata.</p>

<h3>Passo 1 — creare la sandbox senza avviare subito l'agent</h3>
<pre><code>cd ~/my-project
sbx create claude --name my-sandbox .</code></pre>

<h3>Passo 2 — scrivere le variabili nel file persistente</h3>
<p>Le variabili non legate a un servizio supportato da <code>sbx secret</code> vanno scritte 
in <code>/etc/sandbox-persistent.sh</code> dentro la sandbox: questo file viene letto a ogni 
avvio di shell o di agent, quindi le variabili restano valide per tutta la vita della sandbox. 
Il modo più affidabile è entrare prima nella shell della sandbox ed editare il file da lì, 
evitando problemi di escaping delle virgolette tipici quando si passano comandi complessi da 
un terminale Windows.</p>
<pre><code>sbx exec -it my-sandbox bash</code></pre>
<p>Dentro la sandbox.</p>
<pre><code>cat > /etc/sandbox-persistent.sh << 'EOF'
export ANTHROPIC_BASE_URL=https://api.synterolink.com
export ANTHROPIC_AUTH_TOKEN=il-tuo-token
export CLAUDE_CODE_DISABLE_NONESSENTIAL_TRAFFIC=1
export CLAUDE_CODE_ATTRIBUTION_HEADER=0
EOF
source /etc/sandbox-persistent.sh</code></pre>
<p>I valori non vanno racchiusi tra virgolette, dato che URL e token non contengono spazi: 
	aggiungerle farebbe sì che le virgolette diventino parte del valore della variabile, 
	causando poi errori di autenticazione.</p>

<h3>Passo 3 — consentire l'accesso di rete al dominio del provider</h3>
<p>Con la policy predefinita (Balanced), i domini sconosciuti sono bloccati, quindi il 
	traffico verso il provider custom andrebbe consentito esplicitamente.</p>
<pre><code>sbx policy allow network api.synterolink.com</code></pre>

<h3>Passo 4 — avviare la sandbox</h3>
<pre><code>sbx run --name my-sandbox</code></pre>

<h3>Risoluzione problemi comuni</h3>
<p>Se Claude Code continua a chiedere <code>/login</code> anche con le variabili impostate, 
verificare quanto segue.</p>
<ul>
<li>Le variabili sono state effettivamente lette: <code>echo $ANTHROPIC_BASE_URL</code> 
dentro la sandbox non deve restituire valori con virgolette incluse.</li>
<li>Non è presente una variabile <code>ANTHROPIC_API_KEY</code> in conflitto: se impostata 
insieme a <code>ANTHROPIC_AUTH_TOKEN</code>, può avere la precedenza a seconda della 
versione del client.</li>
<li>Non esistono credenziali OAuth salvate in precedenza che il client prova a usare per prime, 
	ad esempio un file di credenziali residuo da un login effettuato in passato con un vero 
	account Claude.</li>
</ul>

<h2>Conclusione</h2>
<p>Docker Sandboxes offre un modo pratico per far lavorare gli agent di coding AI in un 
	ambiente isolato, senza rischi per il sistema host. Il flusso di base con 
	<code>sbx run</code>, <code>sbx ls</code>, <code>sbx stop</code> e <code>sbx rm</code> 
	copre la maggior parte dei casi d'uso quotidiani, mentre kit personalizzati, clone mode, 
	policy di rete e provider API alternativi permettono di adattare l'ambiente a scenari 
	più specifici, dall'uso di agent non ufficialmente supportati fino a configurazioni 
	aziendali con endpoint dedicati.</p>
