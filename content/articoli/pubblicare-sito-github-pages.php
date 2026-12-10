<p>Puoi pubblicare su GitHub Pages un sito statico scritto a mano o generato da un framework. Questa guida usa un branch
  dedicato per distribuire HTML, CSS, JavaScript e immagini.</p>

<h2>Prepara i file da pubblicare</h2>
<ol>
    <li>Crea un repository Git locale e fai il primo commit.</li>
    <li>Crea il repository su GitHub, collegalo come <code>origin</code> e fai il push.</li>
    <li>Raccogli in una cartella i file statici da pubblicare. Se il sito usa un generatore, esegui la sua build e usa
      la cartella di output.</li>
</ol>
<p>Pubblica il contenuto della cartella alla radice di un branch dedicato, ad esempio <code>gh-pages</code>.
  <code>index.html</code> deve trovarsi alla radice del branch. Aggiungi un file <code>.nojekyll</code> per distribuire
  i file statici così come sono.</p>
<p>Se hai Node.js e npm, puoi fare il push con <code>gh-pages</code>. Questo esempio per il Prompt dei comandi di
  Windows usa <code>dist/</code> come cartella di output.</p>
<pre><code class="language-bat">if not exist "dist\.nojekyll" type nul &gt; "dist\.nojekyll"
set "CACHE_DIR=%TEMP%\github-pages-cache"
npx.cmd --yes gh-pages -d dist --dotfiles -b gh-pages</code></pre>
<p>Il comando sincronizza <code>gh-pages</code> con il contenuto di <code>dist/</code>. Usa un branch riservato ai file
  pubblicati.</p>

<h2>Configura GitHub Pages nel browser</h2>
<ol>
    <li>Apri il repository GitHub e vai in <strong>Settings → Pages</strong>.</li>
    <li>In <strong>Build and deployment</strong>, seleziona <strong>Deploy from a branch</strong> come sorgente.</li>
    <li>Imposta il branch <code>gh-pages</code> e la cartella <strong>/ (root)</strong>, poi premi
      <strong>Save</strong>. Se questi valori sono già selezionati, puoi passare alla verifica del deploy.</li>
</ol>
<figure>
    <a href="../../assets/00016/github-pages-branch.webp"><img src="../../assets/00016/github-pages-branch.webp"
      width="930" height="223" loading="lazy"
      alt="GitHub Pages con sorgente Deploy from a branch, branch gh-pages e cartella root."></a>
    <figcaption>La configurazione del branch in Settings → Pages.</figcaption>
</figure>

<h2>Verifica la pubblicazione</h2>
<p>In <strong>Actions</strong>, apri <strong>pages build and deployment</strong> e attendi che il job
  <strong>deploy</strong> riesca. Apri il link del job o usa <strong>Visit site</strong> in <strong>Settings →
  Pages</strong>. L’URL di un sito di progetto è del tipo <code>https://nomeutente.github.io/nome-repo/</code>.
  Controlla la home e almeno una pagina interna con i suoi asset.</p>
<figure>
    <a href="../../assets/00016/github-pages-deploy.webp"><img src="../../assets/00016/github-pages-deploy.webp"
      width="610" height="302" loading="lazy"
      alt="In GitHub Actions i job build, report-build-status e deploy sono completati."></a>
    <figcaption>Il job deploy completato. L’indirizzo del sito di prova è oscurato.</figcaption>
</figure>

<h2>Collega un sottodominio</h2>
<p>Per usare <code>blog.tuodominio.it</code>, aggiungilo in <strong>Settings → Pages → Custom domain</strong> e salva.
  Nel pannello DNS del tuo dominio, crea un record <code>CNAME</code> con nome <code>blog</code> e destinazione
  <code>nomeutente.github.io</code>. Usa il nome del proprietario del repository. La destinazione è solo il nome host,
  senza protocollo o percorso del repository.</p>
<figure>
    <a href="../../assets/00016/github-pages-dominio.webp"><img src="../../assets/00016/github-pages-dominio.webp"
      width="930" height="156" loading="lazy"
      alt="In GitHub Pages si vedono il campo Custom domain e l’opzione Enforce HTTPS."></a>
    <figcaption>Il campo del sottodominio e l’opzione HTTPS.</figcaption>
</figure>
<p>Quando il controllo DNS è passato e il certificato è pronto, attiva <strong>Enforce HTTPS</strong>. GitHub salva il
  dominio in un file <code>CNAME</code> nella radice del branch di pubblicazione. Conserva quel file nei deploy
  successivi. Se usi il comando <code>gh-pages</code> dell’esempio, aggiungi
  <code>--cname blog.tuodominio.it</code>.</p>
<p><a
  href="https://docs.github.com/en/pages/getting-started-with-github-pages/configuring-a-publishing-source-for-your-github-pages-site">Documentazione
  GitHub sulla sorgente di pubblicazione</a> · <a
  href="https://docs.github.com/en/pages/configuring-a-custom-domain-for-your-github-pages-site/managing-a-custom-domain-for-your-github-pages-site">Documentazione
  GitHub sui domini personalizzati</a></p>
