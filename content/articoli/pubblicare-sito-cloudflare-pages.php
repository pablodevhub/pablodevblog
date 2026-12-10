<p>Con Wrangler puoi pubblicare un sito statico su Cloudflare Pages dalla console. Ti servono un account Cloudflare,
  Node.js con npm e una cartella con i file statici del sito.</p>

<h2>Prepara i file statici</h2>
<p>Se il sito usa un generatore, esegui la build. Nei comandi seguenti la cartella di output si chiama
  <code>dist/</code> e contiene <code>index.html</code> alla radice. Sostituisci <code>dist</code> con il percorso della
  tua cartella.</p>

<h2>Autenticati e crea il progetto</h2>
<p>Dal Prompt dei comandi esegui <code>login</code> e autorizza Wrangler nel browser che si apre. Per un progetto nuovo,
  scegli un nome disponibile e il nome del branch di produzione. Nell’esempio il branch si chiama <code>main</code>.</p>
<pre><code class="language-bat">npx.cmd --yes wrangler login
npx.cmd --yes wrangler pages project create nome-progetto --production-branch main</code></pre>
<p>Se il progetto Pages Direct Upload esiste già, puoi passare al deploy usando il suo nome e il branch di produzione
  già configurato. La procedura funziona anche senza un repository Git.</p>

<h2>Pubblica e verifica</h2>
<pre><code class="language-bat">npx.cmd --yes wrangler pages deploy dist --project-name nome-progetto --branch main</code></pre>
<p>Il valore di <code>--branch</code> deve coincidere con il branch di produzione configurato per il progetto. Un branch
  diverso pubblica una preview. In <strong>Workers &amp; Pages → progetto → Deployments</strong> controlla che il nuovo
  deploy sia di produzione, poi apri l’indirizzo principale <code>nome-progetto.pages.dev</code>. Verifica la home, una
  pagina interna e i suoi asset.</p>
<figure>
    <a href="../../assets/00017/cloudflare-pages-produzione.webp"><img
      src="../../assets/00017/cloudflare-pages-produzione.webp" width="1115" height="194" loading="lazy"
      alt="La dashboard mostra un deploy Production riuscito dal branch main."></a>
    <figcaption>Il deploy di produzione dopo la pubblicazione con Wrangler.</figcaption>
</figure>
<p>Puoi consultare l’elenco dei deploy di produzione anche dalla console.</p>
<pre><code class="language-bat">npx.cmd --yes wrangler pages deployment list --project-name nome-progetto --environment production</code></pre>
<p>Per ogni aggiornamento, rigenera i file statici e ripeti il comando <code>pages deploy</code>.</p>

<h2>Collega un sottodominio</h2>
<ol>
    <li>Nel progetto Pages apri <strong>Custom domains → Set up a custom domain</strong>, inserisci un sottodominio come
      <code>blog.tuodominio.it</code> e continua.</li>
    <li>Se la zona DNS è già gestita in Cloudflare, conferma il record proposto. Con un altro provider DNS, aggiungi un
      record <code>CNAME</code> con nome <code>blog</code> e destinazione <code>nome-progetto.pages.dev</code>, usando
      l’hostname esatto mostrato da Pages.</li>
    <li>Attendi la verifica del dominio e del certificato. Poi apri <code>https://blog.tuodominio.it</code> per
      controllare che il sito risponda.</li>
</ol>
<figure>
    <a href="../../assets/00017/cloudflare-pages-dominio.webp"><img
      src="../../assets/00017/cloudflare-pages-dominio.webp" width="1060" height="217" loading="lazy"
      alt="Nella scheda Custom domains è disponibile il pulsante Set up a custom domain."></a>
    <figcaption>Il pulsante da cui avviare la configurazione del sottodominio.</figcaption>
</figure>
<p><a href="https://developers.cloudflare.com/pages/get-started/direct-upload/">Documentazione Cloudflare su Direct
  Upload</a> · <a href="https://developers.cloudflare.com/pages/configuration/custom-domains/">Documentazione Cloudflare
  sui domini personalizzati</a></p>
