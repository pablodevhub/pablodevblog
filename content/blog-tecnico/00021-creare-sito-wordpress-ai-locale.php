<p>
  Realizzare un sito WordPress senza dipendere da page builder proprietari o catene di build complesse è
  possibile usando un flusso locale guidato da un agente AI. Questa guida organizza in modo operativo e
  ripetibile l'approccio mostrato da LearnWebCode nei due tutorial
  <a href="https://youtu.be/V-xqthkNvys" target="_blank" rel="noopener noreferrer">AI WordPress For Beginners
  (Zero Vendor Lock-In)</a> e
  <a href="https://youtu.be/9IsvgbQBuuU" target="_blank" rel="noopener noreferrer">AI WordPress From Reference
  Design Guide</a>.
</p>

<p>
  L'obiettivo è partire da un tema classico completamente vuoto su LocalWP, collegare l'agente AI alla
  cartella del tema e fornirgli accesso controllato alla REST API tramite un file <code>.env</code>. Sarà il
  modello stesso a decidere come strutturare campi e componenti, evitando strumenti di build superflui.
</p>

<h2>Prerequisiti e strumenti</h2>

<p>
  Prima di iniziare, prepara gli strumenti elencati nella tabella seguente. Tutto il lavoro iniziale avviene in
  locale sul tuo computer, senza esporre nulla online.
</p>

<table>
  <thead>
    <tr>
      <th>Strumento</th>
      <th>Funzione nel flusso</th>
      <th>Note operative</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>LocalWP</td>
      <td>Ambiente WordPress locale</td>
      <td>Include server locale, database e Mailpit per testare le email</td>
    </tr>
    <tr>
      <td>WordPress (nuova istanza)</td>
      <td>CMS di base</td>
      <td>Un solo utente amministratore (<code>admin</code>)</td>
    </tr>
    <tr>
      <td>Secure Custom Fields (SCF)</td>
      <td>Gestione campi e tipi di contenuto</td>
      <td>Alternativa ufficiale e gratuita ad ACF</td>
    </tr>
    <tr>
      <td>Agente AI locale</td>
      <td>Scrittura codice e chiamate API</td>
      <td>Qualsiasi agente con accesso ai file della cartella del tema</td>
    </tr>
    <tr>
      <td>WooCommerce e Stripe (opzionali)</td>
      <td>Estensione negozio online</td>
      <td>Solo se desideri aggiungere la vendita online al sito vetrina</td>
    </tr>
    <tr>
      <td>All-in-One WP Migration</td>
      <td>Esportazione e deploy</td>
      <td>Plugin gratuito per trasferire il sito locale in produzione</td>
    </tr>
  </tbody>
</table>

<h2>Passo 1: Creare l'istanza WordPress locale su LocalWP</h2>

<ol>
  <li>Apri LocalWP e crea un nuovo sito con configurazione standard.</li>
  <li>
    Durante la creazione dell'istanza, imposta <strong>un solo utente</strong> con nome utente
    <code>admin</code> e una password temporanea adatta all'ambiente locale.
  </li>
  <li>Avvia il sito, accedi alla bacheca di WordPress e raggiungi <code>Impostazioni &gt; Permalink</code>.</li>
  <li>
    Seleziona la struttura <strong>Nome del post</strong> e salva: i permalink parlanti sono indispensabili
    affinché gli endpoint della REST API funzionino correttamente.
  </li>
</ol>

<h2>Passo 2: Creare e attivare il tema classico vuoto</h2>

<p>
  Apri la cartella del sito generata da LocalWP e spostati nel percorso
  <code>app/public/wp-content/themes/</code>. Crea una nuova cartella per il tuo tema, ad esempio
  <code>mio-tema-vetrina</code>, e inserisci al suo interno due soli file.
</p>

<h3>File style.css</h3>

<p>
  Questo file contiene esclusivamente l'intestazione minima necessaria a WordPress per riconoscere il tema:
</p>

<pre><code>/*
Theme Name: Mio Tema Vetrina
Author: Nome Autore
Description: Tema WordPress classico sviluppato in locale con agente AI.
Version: 1.0
*/</code></pre>

<h3>File index.php</h3>

<p>
  Crea nella stessa cartella un file <code>index.php</code> completamente vuoto (zero righe di codice). A questo
  punto entra nella bacheca WordPress, vai su <code>Aspetto &gt; Temi</code> e attiva <strong>Mio Tema
  Vetrina</strong>. Finché l'agente non avrà generato i template, il front-end mostrerà una pagina bianca: è il
  comportamento atteso.
</p>

<h2>Passo 3: Generare l'Application Password e creare il file .env</h2>

<p>
  Per consentire all'agente AI di creare pagine, menu e contenuti di esempio direttamente tramite REST API,
  genera una Application Password sull'unico utente presente:
</p>

<ol>
  <li>Nella bacheca WordPress apri <code>Utenti &gt; Profilo</code>.</li>
  <li>Scorri fino alla sezione <strong>Password delle applicazioni</strong> (Application Passwords).</li>
  <li>Inserisci un nome descrittivo, ad esempio <code>agente-ai-locale</code>, e clicca su Aggiungi.</li>
  <li>Copia subito la stringa generata da WordPress (composta da sei gruppi di caratteri).</li>
</ol>

<p>
  Ora crea un file chiamato <code>.env</code> direttamente dentro
  <code>app/public/wp-content/themes/mio-tema-vetrina/.env</code> e incolla questo contenuto adattando i
  valori al tuo sito locale:
</p>

<pre><code>WP_SITE_URL=http://mio-sito.local
WP_USERNAME=admin
WP_APP_PASSWORD="xxxx xxxx xxxx xxxx xxxx xxxx"</code></pre>

<p>
  Le virgolette intorno a <code>WP_APP_PASSWORD</code> evitano errori di lettura dovuti agli spazi. Ricorda che
  questo file serve solo durante lo sviluppo locale e andrà rimosso prima del trasferimento online.
</p>

<h2>Passo 4: Installare Secure Custom Fields (SCF)</h2>

<p>
  Dalla bacheca di WordPress vai su <code>Plugin &gt; Aggiungi plugin</code>, cerca <strong>Secure Custom
  Fields</strong>, installalo e attivalo. SCF è l'alternativa ufficiale ad ACF mantenuta su WordPress.org e
  consente all'agente di rendere modificabili dalla bacheca testi, immagini ed elenchi senza legare il sito a
  soluzioni proprietarie.
</p>

<h2>Passo 5: Configurare l'agente AI e i riferimenti visivi</h2>

<p>
  Apri il tuo agente AI impostando la cartella del tema (<code>app/public/wp-content/themes/mio-tema-vetrina</code>)
  come directory root del progetto.
</p>

<p>
  Se vuoi guidare il design partendo da materiali pronti (flusso <em>Reference Design</em>), crea una
  sottocartella dedicata dentro il tema, ad esempio <code>reference/</code>, e inserisci al suo interno immagini
  del progetto, screenshot di ispirazione o eventuali bozze HTML/CSS. L'agente leggerà quei file prima di
  costruire i template del tema.
</p>

<h2>Passo 6: I prompt operativi pronti all'uso</h2>

<p>
  I prompt seguono uno stile diretto e conversazionale: all'inizio di ciascuno trovi i parametri da compilare,
  seguiti dalle istruzioni funzionali rivolte all'agente. Le scelte tecniche interne restano al modello.
</p>

<h3>Prompt 1: Creazione del sito vetrina</h3>

<p>
  Compila i parametri iniziali e invia questo prompt per costruire il sito vetrina e popolarlo tramite REST
  API:
</p>

<pre data-code-preview><code>--- PARAMETRI DA COMPILARE ---
ATTIVITÀ E PROGETTO: [es. Fattoria didattica biologica / Studio tecnico]
OBIETTIVO DEL SITO: scoperta nella serp e vendita dei propri servizi e invito a contattarci
LINGUA E TONO: Italiano, tono chiaro, accogliente e professionale. No frasi fatte e linguaggio non naturale
CARTELLA RIFERIMENTI: ...
PAGINE E NAVIGAZIONE: decidi tu le pagine, il sito professionale deve essere completo
FUNZIONALITÀ RICHIESTE: .....
STILE E DETTAGLI VISIVI: [es. Design pulito, colori presi dai riferimenti, animazioni discrete con GSAP]
-----------------------------

Questa cartella è un tema WordPress a blocchi. Crea un sito web completo e curato per l'attività descritta nei parametri qui sopra, nella lingua e con il tono indicati.

Nel file .env presente in questa cartella trovi username WordPress, Application Password e URL locale: hai tutto quello che ti serve per visualizzare il sito, costruirlo, popolarlo e testarlo usando la REST API di WordPress e la Abilities API.

Nella sottocartella indicata in CARTELLA RIFERIMENTI (se esiste) trovi i materiali di partenza (immagini e, se presenti, file HTML/CSS o bozze grafiche di riferimento): usali per costruire il layout del tema, rendilo fedele nello stile e utilizza quelle immagini anche come immagini in evidenza per pagine, articoli ed eventuali schede di contenuto.

Realizza tutte le pagine e le funzionalità elencate nei parametri qui sopra, assicurandoti che ogni collegamento in header e footer punti a pagine reali popolate con contenuti dimostrativi credibili. Rendi facilmente modificabili dalla bacheca di WordPress tutte le sezioni principali, gli elenchi dinamici e i contenuti gestiti dal proprietario del sito: decidi tu in autonomia se strutturarli con il plugin Secure Custom Fields (SCF, già installato e attivo) oppure creando blocchi custom di Gutenberg. Se scegli di creare blocchi custom, non crearli come plugin ma registrali direttamente in questa cartella del tema usando SOLO plain vanilla JS, senza usare npm, Node, webpack, Vite o alcuno strumento di build.

Cura il responsive su desktop e mobile e, una volta finito, verifica che tutto funzioni sull'URL locale senza errori.</code></pre>

<h3>Prompt 2 (opzionale): Integrazione WooCommerce con gateway di test</h3>

<p>
  Se vuoi aggiungere una parte e-commerce, installa e attiva prima WooCommerce dalla bacheca WordPress, poi
  usa questo prompt per collegare il negozio al tema e testare ordini ed email in locale:
</p>

<pre data-code-preview><code>--- PARAMETRI DA COMPILARE ---
PRODOTTO O SERVIZIO DA VENDERE: [es. Pass annuale digitale da 99 EUR / Pacchetto consulenza]
DETTAGLI PRODOTTO E PREZZO: [es. Prodotto digitale, 99 EUR, visibile nell'area riservata dopo l'acquisto]
VALUTA: [es. EUR]
EMAIL DI TEST: [es. cliente-prova@esempio.local]
-----------------------------

Ho appena installato e attivato il plugin WooCommerce. Integra il negozio in questo tema mantenendo lo stile del sito e crea il prodotto o servizio indicato nei parametri qui sopra.

Per ora configura un gateway di pagamento di test e al termine dimmi quali dati di carta fittizi posso usare per provare gli acquisti. Gli utenti guest devono poter completare l'acquisto scegliendo l'opzione che crea automaticamente il loro account su WordPress e invia loro un'email con il link per impostare la password (verificherò l'arrivo dell'email in locale su Mailpit usando l'indirizzo di test indicato sopra).

Quando i clienti sono collegati e visitano il sito, devono poter vedere il loro acquisto o area dedicata sul front-end, usando i permessi standard di WooCommerce in modo che non possano vedere in alcun modo la bacheca amministrativa di WordPress. Assicurati che il link al negozio e alla pagina dedicata all'acquisto siano presenti sia nell'header sia nel footer.

Se ritieni utile rendere modificabili dalla bacheca dettagli aggiuntivi delle pagine negozio o prodotto, decidi tu in autonomia se usare Secure Custom Fields (SCF) oppure blocchi custom di Gutenberg; in caso di blocchi custom, registrali direttamente in questo tema usando SOLO plain vanilla JS, senza npm, Node, webpack, Vite o strumenti di build.</code></pre>

<h3>Prompt 3 (opzionale): Passaggio dal gateway di test a Stripe</h3>

<p>
  Dopo aver testato un ordine completo su Mailpit, installa e attiva il plugin ufficiale <strong>WooCommerce
  Stripe Payment Gateway</strong> dalla bacheca WordPress e invia questo prompt:
</p>

<pre data-code-preview><code>--- PARAMETRI DA COMPILARE ---
MODALITÀ STRIPE: [es. Modalità test/sandbox in locale prima del lancio]
METODI DI PAGAMENTO: [es. Carta di credito/debito, Apple Pay, Google Pay]
VALUTA: [es. EUR]
-----------------------------

Ho appena installato e attivato il plugin ufficiale WooCommerce Stripe Payment Gateway. Sostituisci il gateway di pagamento di test usato finora con Stripe e integra visivamente il checkout con lo stile di questo tema.

Disattiva il gateway provvisorio, prepara la configurazione per usare Stripe nella modalità, valuta e metodi di pagamento indicati sopra e rifinisci gli stili CSS del tema attorno ai campi carta e ai pulsanti rapidi di Stripe in modo che funzionino bene su desktop e mobile senza conflitti.

Non inserire chiavi segrete o token nei file del tema: spiegami invece i passaggi esatti da fare nelle impostazioni di WooCommerce per collegare l'account Stripe, e indicami una carta di test ufficiale Stripe per simulare un pagamento e verificare il cambio di stato dell'ordine e le email su Mailpit.</code></pre>

<h2>Passo 7: Verifiche finali, pulizia e deploy in produzione</h2>

<p>
  Prima di pubblicare il sito online, esegui una verifica sistematica dell'ambiente locale e metti in sicurezza
  credenziali e file del tema.
</p>

<h3>Controlli in locale</h3>

<ul>
  <li>Naviga tutte le pagine del sito in LocalWP controllando la resa su schermo desktop e mobile.</li>
  <li>
    Prova a modificare un titolo o un'immagine dalla bacheca WordPress per verificare che i contenuti creati
    con SCF o blocchi custom rispondano subito alle modifiche.
  </li>
  <li>
    Invia un messaggio dal modulo contatti (e, se hai attivato WooCommerce, esegui un ordine di prova)
    controllando in LocalWP su <code>Tools &gt; Mailpit &gt; Open Mailpit</code> che tutte le email vengano
    recapitate correttamente.
  </li>
</ul>

<h3>Pulizia e sicurezza prima del trasferimento</h3>

<ol>
  <li>
    <strong>Rimuovi o sposta il file <code>.env</code></strong> al di fuori della cartella del tema e della
    directory pubblica <code>app/public/</code>.
  </li>
  <li>
    In WordPress, vai su <code>Utenti &gt; Profilo</code> e revoca la Application Password generata per il lavoro
    in locale.
  </li>
  <li>
    Se nella sottocartella <code>reference/</code> avevi inserito bozze HTML o screenshot di ispirazione che
    non servono al tema in produzione, eliminali prima di esportare.
  </li>
  <li>
    <strong>Cambia la password dell'utente <code>admin</code></strong> impostando una password robusta e
    univoca destinata all'ambiente di produzione.
  </li>
</ol>

<h3>Deploy con WP All-in-One Migration</h3>

<ol>
  <li>
    Nell'istanza locale installa e attiva il plugin <strong>All-in-One WP Migration</strong> (WP All-in-One
    Migration).
  </li>
  <li>
    Apri <code>All-in-One WP Migration &gt; Esporta</code>, scegli <strong>Esporta su &gt; File</strong> e
    scarica l'archivio <code>.wpress</code> sul tuo computer.
  </li>
  <li>
    Sul server di produzione installa una copia pulita di WordPress con il medesimo plugin attivo, vai su
    <code>Importa &gt; File</code> e carica il pacchetto esportato.
  </li>
  <li>
    Al termine dell'importazione accedi alla bacheca con le nuove credenziali di produzione, apri
    <code>Impostazioni &gt; Permalink</code> e clicca due volte su <strong>Salva le modifiche</strong> per
    rigenerare le regole di riscrittura degli URL.
  </li>
  <li>
    Se il sito include WooCommerce con Stripe, passa dalle chiavi di test alle credenziali live nelle
    impostazioni di pagamento e verifica che il certificato HTTPS sia attivo sul dominio pubblico.
  </li>
</ol>