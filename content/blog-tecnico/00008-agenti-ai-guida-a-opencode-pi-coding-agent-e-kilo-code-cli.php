
<p>Questa guida fornisce un'introduzione pratica e approfondita all'utilizzo di tre potenti 
  strumenti per lo sviluppo assistito dall'IA: OpenCode, Pi Coding Agent e Kilo Code CLI. 
  Ci concentreremo sull'installazione, la configurazione di base, i comandi essenziali, 
  la gestione di skill e sub-agenti, e l'integrazione con servizi esterni per aiutarti 
  a integrare questi agenti nel tuo flusso di lavoro in modo efficace.</p>

<h2>1. OpenCode</h2>

<p><a href="https://opencode.ai/">OpenCode</a> è un agente di programmazione AI open source disponibile come interfaccia
  per terminale (TUI), app desktop o estensione per IDE.</p>

<h3>1.1 Installazione</h3>

<p>Il modo più semplice per installare OpenCode è tramite lo script di installazione:</p>

<pre><code>curl -fsSL https://opencode.ai/install | bash</code></pre>

<p>In alternativa, previa installazione di nodejs, puoi installarlo con <code>npm</code>:</p>

<pre><code>npm install -g opencode-ai</code></pre>

<p>Su sistemi Windows la documentazione ufficiale consiglia si 
  usare <a href="https://learn.microsoft.com/en-us/windows/wsl/install">WSL</a>. 
Se non sai cosa è WSL ti consiglio questa 
<a href="https://dev.pubcloud.net/windows-subsystem-of-linux-in-windows-11/">guida</a>. 
In breve dopo aver installato WSL puoi 
installare OpenCode con</p>

<pre><code>curl -fsSL https://opencode.ai/install | bash</code></pre>

<p>Da dentro un terminale Linux con WSL naviga nella cartella di interesse ed esegui il 
  comando opencode</p>

<pre><code>cd /mnt/c/Users/YourName/project
opencode</code></pre>

<p>Usando WSL i file di configurazione e sessioni sono memorizzati dentro <code>~/.local/share/opencode/</code></p>

<h3>1.2 Configurazione Iniziale</h3>

<p>Dopo l'installazione, devi configurare un provider LLM. OpenCode supporta vari provider, 
  e puoi connetterti tramite il comando <code>/connect</code> nella TUI:</p>

<ol>
<li>Esegui <code>/connect</code> nella TUI di OpenCode.</li>
<li>Seleziona il tuo provider (esempio OpenAI, ANtropic, OpenRouter, eccetera)</li>
<li>Incolla la chiave API quando richiesto.</li>
</ol>

<p>N.B. Nel caso di utilizzo di <strong>Requesty</strong> se vedi un sottoinsieme di modelli 
(e non tutti i modelli disponibili sul sito) li puoi settare andando a modificare il file di 
configurazione opencode.json da creare nella cartella <code>~/.config/opencode/</code>. 
Inserisci l'API di Requesty e aggiungi nella sezione models i modelli desiderati:</p>

<pre><code>{
  "$schema": "https://opencode.ai/config.json",
  "provider": {
    "requesty-extra": {
      "npm": "@ai-sdk/openai-compatible",
      "name": "Requesty (Extra Models)",
      "options": {
        "baseURL": "https://router.requesty.ai/v1",
        "apiKey": "....."
      },
      "models": {
        "zai/GLM-5.1":         { "name": "GLM 5.1 (Zai)" },
        "inceptron/glm-5.1":   { "name": "GLM 5.1 (Inceptron)" },
        "novita/zai-org/glm-4.6": { "name": "GLM 4.6 (Novita)" }
      }
    }
  }
}</code></pre>

<p>Per rendere effettive le modifiche riavvia OpenCode. I nuovi modelli compariranno sotto 
  il gruppo <strong>Requesty (Extra Models)</strong></p>

<h3>1.3 Inizializzazione del Progetto</h3>

<p>Per utilizzare OpenCode su un progetto esistente:</p>

<ol>
  <li>Naviga nella directory del tuo progetto <code>cd /path/to/project</code></li>
  <li>Avvia OpenCode <code>opencode</code></li>
  <li>Inizializza OpenCode per il progetto con il comando <code>/init</code>. Questo farà analizzare 
    il progetto a OpenCode e creerà un file <code>AGENTS.md</code> nella root del progetto. 
    Questo aiuta OpenCode a comprendere la struttura e gli stili di codice utilizzati.</li>
</ol>

<p>Il file <code>AGENTS.md</code> nella root del progetto verrà incluso nel contesto della conversazione. 
  Se hai già un file AGENTS.md, eseguendo il comando <code>init</code>, questo migliorerà il contenuto 
  del file, mantenendo le istruzioni precedentemente contenute.</p>

<p>Il file AGENTS.md può essere definito in diverse posizioni</p>

<ol>
  <li>file <code>AGENTS.md</code> nella root del progetto</li>
  <li>file <code>AGENTS.md</code> globale nella cartella <code>~/.config/opencode/</code> che verrà preso in
  considerazione 
    da ogni sessione opencode</li>
</ol>

<p>Opencode può anche leggere i file markdown creati per <strong>Claude Code</strong></p>

<ol>
  <li><code>CLAUDE.md</code> nella root del progetto, per regole relative a un progetto</li>
  <li><code>~/.claude/CLAUDE.md</code> per regole globali</li>
  <li><code>~/.claude/skills/</code> per le skills degli agents</li>
</ol>

<p>L'ordine di precedenza di questi files markdown è il seguente, dove il primo trovato 
  vince su quelli successivi</p>

<ol>
  <li>File locali <code>AGENTS.md</code>, <code>CLAUDE.md</code></li>
  <li>File globale <code>~/.config/opencode/AGENTS.md</code></li>
  <li>Claude Code file <code>~/.claude/CLAUDE.md</code></li>
</ol>

<h3>1.4 Comandi Interni Essenziali</h3>

<p>OpenCode include diversi comandi integrati per gestire il flusso di lavoro:</p>

<ul>
  <li><code>/init</code> Inizializza OpenCode per il progetto corrente, creando AGENTS.md nella directory corrente.</li>
  <li><code>/connect</code> Configura i provider LLM e le chiavi API.</li>
  <li><code>&lt;TAB&gt;</code> Passa dalla modalità Plan Mode alla modalità Build Mode, e viceversa</li>
  <li><code>/models</code> Mostra i modelli LLM disponibili</li>
  <li><code>/undo</code> Annulla l'ultima serie di modifiche apportate dall'agente.</li>
  <li><code>/redo</code> Ripristina le modifiche annullate.</li>
  <li><code>/compact</code> Compatta facendo un riassunto della sessione corrente</li>
  <li><code>/new</code> avvia una nuova sessione</li>
  <li><code>/sessions</code> mostra le sessioni esistenti, utile anche per cambiare sessione</li>
  <li><code>/help</code> Mostra la guida e i comandi disponibili.</li>
</ul>

<h3>1.5 Pianifica e Scrivi</h3>

<p>Opencode raccomanda prima di richiedere una modifica di pianificare tale modifica. 
  Per fare ciò premi <code>&lt;TAB&gt;</code> per passare nella modalità <strong>Plan</strong> di modo da non scrivere
  modifiche 
  nel codice. Una volta deciso e modificato il piano di azione proposto è possibile scrivere 
  e implementare tali modifiche nel codice. Per fare ciò premere di nuovo <code>&lt;TAB&gt;</code> per passare 
  alla modalità <code>BUILD</code> e chiedere al modello llm di implemtare tali modifiche.</p>

<p>Per modifiche più modeste è possibile chiedere direttamente al modello LLM di implemtare 
  le modifiche, senza passare dallo step di <strong>pianificazione</strong>.</p>

<h3>1.6 Comandi Personalizzati</h3>

<p>Puoi estendere le funzionalità di OpenCode creando comandi personalizzati per 
  automatizzare task ripetitivi. Questi comandi si definiscono tramite file Markdown 
  nella directory <code>commands/</code> (globale in 
  <code>~/.config/opencode/commands/</code> o locale in <code>.opencode/commands/</code>).</p>

<p>Esempio di creazione di un comando <code>.opencode/commands/test.md</code> richiamabile con <code>/test</code>:</p>

<pre><code>---
description: Esegue i test con copertura
agent: build
model: anthropic/claude-3-5-sonnet-20241022
---
Esegui la suite di test completa con il report di copertura e mostra eventuali fallimenti.
Concentrati sui test falliti e suggerisci correzioni.</code></pre>

<p>Puoi eseguire questo comando digitando <code>/test</code> nella TUI.</p>

<p>Nei prompt dei comandi personalizzati puoi usare:</p>

<ul>
  <li><code>$ARGUMENTS</code> o <code>$1</code>, <code>$2</code> per passare argomenti.</li>
  <li><code>!comando</code> per inserire l'output di un comando bash (es. <code>!npm test</code>).</li>
  <li><code>@file</code> per includere il contenuto di un file specifico.</li>
</ul>

<p>Per esempi dettagliati vedere la <a href="https://opencode.ai/docs/commands/">documentazione</a></p>

<h3>1.7 Agenti e Sub-agenti</h3>

<p>In Opencode esistono due tipi di agenti: agenti primari e sub-agenti. 
Questi vengono utilizzati per gestire compiti diversi.</p>

<p>Con gli agenti primari ci interagisco direttamente. Posso switchare da un agente primario 
  all-altro con il tasto TAB. Gli agenti primari pre esistenti sono BUILD e PLAN:</p>

<p><strong>Agenti Primari Integrati:</strong></p>

<ul>
  <li><strong>Build</strong>: L'agente predefinito con tutti gli strumenti abilitati 
  (scrittura, modifica, bash). Ideale per lo sviluppo attivo.</li>
  <li><strong>Plan</strong>: Un agente limitato per la pianificazione e l'analisi. Di default, 
  richiede conferma (<code>ask</code>) per modifiche ai file e comandi bash. Utile per analizzare il codice 
  senza apportare modifiche dirette.</li>
</ul>

<p>I sub-agenti vengono invocati dagli agenti primari per compiti specifici. Li posso 
  invocare menzionandoli con il carattere @ (es. <code>@general aiutami a cercare questa funzione</code>).</p>

<p>Opencode dispone di 3 sub-agenti installati:</p>

<ul>
<li><strong>General</strong>: Agente general-purpose per ricerche complesse e task multi-step. 
Ha accesso completo agli strumenti (tranne todo).</li>
<li><strong>Explore</strong>: Agente in sola lettura per esplorare rapidamente la codebase. 
Non può modificare file.</li>
<li><strong>Scout</strong>: Agente in sola lettura per esplorare documentazione e dependency</li>
</ul>

<p>Puoi creare agenti personalizzati configurandoli nel file <code>opencode.json</code> o creando file 
  Markdown nella directory <code>agents/</code> (es. <code>.opencode/agents/review.md</code>).</p>

<h3>1.8 Integrazione con Servizi Esterni (MCP)</h3>

<p>OpenCode supporta il Model Context Protocol (MCP) per integrare strumenti e servizi esterni. 
  I server MCP possono essere locali o remoti e si configurano 
  nel file <code>opencode.json</code> (o <code>opencode.jsonc</code>).</p>

<p>Aggiungere un Server MCP Locale:</p>

<pre><code>{
  "mcp": {
    "mcp_everything": {
      "type": "local",
      "command": ["npx", "-y", "@modelcontextprotocol/server-everything"],
      "enabled": true,
      "environment": {
        "MY_ENV_VAR": "my_env_var_value",
      }
    }
  }
}</code></pre>

<p>Aggiungere un Server MCP Remoto (con OAuth):</p>

<p>OpenCode gestisce automaticamente l'autenticazione OAuth per i server remoti.</p>

<pre><code>{
  "mcp": {
    "my-oauth-server": {
      "type": "remote",
      "url": "https://mcp.example.com/mcp",
      "enabled": true,
      "headers": {
        "Authorization": "Bearer MY_API_KEY"
      }
    }
  }
}</code></pre>

<p>Se il server richiede autenticazione, OpenCode ti chiederà di autenticarti al primo utilizzo. 
  Puoi anche gestire l'autenticazione manualmente con i comandi CLI:</p>

<ul>
<li><code>opencode mcp auth &lt;server-name&gt;</code>: Avvia l'autenticazione.</li>
<li><code>opencode mcp list</code>: Elenca i server MCP e il loro stato.</li>
<li><code>opencode mcp logout &lt;server-name&gt;</code>: Rimuove le credenziali.</li>
</ul>

<p>Una volta configurato, puoi chiedere a OpenCode di utilizzare lo strumento MCP nei tuoi prompt 
  (es. <strong>usa lo strumento mcp_everything per...</strong>).</p>

<h3>1.9 Altro da sapere</h3>

<p>Per fare riferimento a un file nel progetto usare il simbolo @</p>

<pre><code>How is auth handled in @packages/functions/src/api/index.ts?</code></pre>

<p>Per eseguire un comando shell, far precedere comando con il simbolo !</p>

<pre><code>!ls -la</code></pre>

<h2>2. Pi Coding Agent</h2>

<p><a href="https://pi.dev/">Pi Coding Agent</a> è un agente di codifica open source minimale, focalizzato sull'essere
estensibile 
  e self-documenting. A differenza di altri agenti, Pi inizia con un set limitato di strumenti 
  (<code>read</code>, <code>write</code>, <code>edit</code>, <code>bash</code>) e permette 
  agli utenti di costruire il proprio ambiente.</p>

<h3>2.1 Installazione</h3>

<p>Pi Coding Agent può essere installato globalmente tramite <code>npm</code> o <code>pnpm</code>:</p>

<pre><code>npm install -g @earendil-works/pi-coding-agent
# oppure
pnpm add -g @earendil-works/pi-coding-agent</code></pre>

<h3>2.2 Utilizzo Base e Comandi</h3>

<p>Dopo l'installazione, avvia Pi nel tuo terminale digitando <code>pi</code>. La sua filosofia è quella di 
  essere un assistente di codifica minimale e personalizzabile.</p>

<ul>
	<li><strong>Invio messaggi:</strong> Premi <strong>Enter</strong> per inviare un messaggio di "steering" 
	(interrompe gli strumenti correnti). Premi <strong>Alt+Enter</strong> per un messaggio di "follow-up" (attende che
	l'agente finisca).</li>
	<li><strong>Cambio modello:</strong> Usa <code>/model</code> o <code>Ctrl+L</code> per cambiare modello durante 
	la sessione. <strong>Ctrl+P</strong> per scorrere i preferiti.</li>
	<li><strong>Navigazione sessione:</strong> Le sessioni sono salvate come alberi. 
	Usa <code>/tree</code> per navigare a un punto precedente.</li>
	<li><strong>Esportazione:</strong> Usa <code>/export</code> per esportare in HTML o <code>/share</code> per creare 
	un gist GitHub condivisibile.</li>
</ul>

<h3>2.3 Estensioni, Skill e Sub-agenti</h3>

<p>Pi non ha funzionalità come sub-agenti o plan mode integrate di default, ma ti 
	permette di costruirle o installarle tramite pacchetti.</p>

<ul>
<li>Pacchetti (Packages): Puoi installare estensioni, skill, prompt e 
temi tramite npm o git</li>
</ul>

<pre><code>pi install npm:@foo/pi-tools
pi install git:github.com/badlogic/pi-doom</code></pre>

<ul>
	<li>Sub-agenti: Esistono pacchetti della community 
	(come <code>pi-subagents</code> o <code>@tintinweb/pi-subagents</code>) che aggiungono il supporto per i sub-agenti a
	Pi. 
	Questi pacchetti definiscono agenti con set di strumenti specifici 
	(es. <code>Explore</code> con solo <code>read</code>, <code>bash</code>, <code>grep</code>, <code>find</code>,
	<code>ls</code>).</li>
	<li>Integrazione MCP: Pi supporta l'integrazione con server MCP 
	tramite estensioni specifiche (es. <code>pi-mcp</code>), permettendo di collegarsi a servizi 
	esterni come Chrome DevTools o altri strumenti compatibili con MCP.</li>
</ul>

<h2>3. Kilo Code CLI</h2>

<p><a href="https://kilo.ai/">Kilo Code CLI</a> è una potente interfaccia a riga di comando che fa parte della
piattaforma 
	di ingegneria agentica Kilo. È un fork di OpenCode, migliorato per integrarsi 
	nell'ecosistema Kilo, offrendo funzionalità avanzate di generazione di codice, 
	automazione e debugging.</p>

<h3>3.1 Installazione</h3>

<p>Puoi installare Kilo Code CLI globalmente usando <code>npm</code>:</p>

<pre><code>npm install -g @kilocode/cli</code></pre>

<p>In alternativa, puoi eseguirlo direttamente con <code>npx</code> senza installazione globale:</p>

<pre><code>npx @kilocode/cli</code></pre>

<h3>3.2 Utilizzo Base e Modalità (Agenti)</h3>

<p>Dopo l'installazione, puoi avviare Kilo in qualsiasi directory di progetto:</p>

<pre><code>kilo</code></pre>

<p>Kilo offre diverse modalità (o agenti) per gestire compiti specifici:</p>

<ul>
	<li>Architect (Pianificazione): Utilizzato per la pianificazione e l'analisi. Simile alla modalità Plan di
	OpenCode.</li>
	<li>Coder (Codifica): L'agente principale per la generazione e la modifica del codice.</li>
	<li>Debugger (Debugging): Specializzato nell'individuazione e risoluzione di bug.</li>
</ul>

<p>Puoi anche creare modalità personalizzate per adattare Kilo al tuo flusso di lavoro.</p>

<h3>3.3 Comandi CLI Utili</h3>

<p>Kilo Code CLI offre diversi comandi per gestire l'ambiente e le integrazioni:</p>

<ul>
	<li><code>kilo run --auto "messaggio"</code>: Esegue Kilo in modalità autonoma (ideale per CI/CD). 
		Disabilita le richieste di permesso.</li>
	<li><code>kilo mcp</code>: Gestisce i server MCP.
		<ul>
		<li><code>kilo mcp add</code>: Aggiunge un server MCP.</li>
		<li><code>kilo mcp list</code> (o <code>ls</code>): Elenca i server MCP e il loro stato.</li>
		<li><code>kilo mcp auth [name]</code>: Autentica con un server MCP abilitato per OAuth.</li>
		<li><code>kilo mcp logout [name]</code>: Rimuove le credenziali OAuth per un server MCP.</li>
		<li><code>kilo mcp debug &lt;name&gt;</code>: Esegue il debug della connessione OAuth per un server MCP.</li>
		</ul>
	</li>
</ul>

<h3>3.4 Integrazione con Servizi Esterni (MCP)</h3>

<p>Come OpenCode, Kilo Code CLI supporta nativamente il Model Context Protocol (MCP). 
    Puoi utilizzare i comandi <code>kilo mcp</code> (descritti sopra) per aggiungere e gestire server MCP, 
    permettendo a Kilo di interagire con API esterne, database e altri strumenti durante la generazione del codice.</p>
