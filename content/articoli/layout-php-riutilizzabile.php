<p>Quando più pagine condividono la stessa struttura, un <strong>layout comune</strong> permette di aggiornare menu e
  footer da un solo file.</p>

<h2>Separa i ruoli</h2>
<table>
    <caption>Responsabilità dei template</caption>
    <thead>
        <tr><th scope="col">File</th><th scope="col">Responsabilità</th></tr>
    </thead>
    <tbody>
        <tr><th scope="row"><code>layout.php</code></th><td>Struttura HTML, navigazione e footer.</td></tr>
        <tr><th scope="row"><code>home.php</code></th><td>Contenuto specifico della Home.</td></tr>
    </tbody>
</table>
<blockquote>
    <p>Un template di pagina dovrebbe contenere solo ciò che serve a quella pagina.</p>
</blockquote>

<h2>Componi la pagina</h2>
<ol>
    <li>Prepara il titolo e il contenuto della pagina.</li>
    <li>Passali al layout condiviso.</li>
</ol>

<h3>Un esempio minimo</h3>
<pre><code class="language-php">&lt;?php
$title = 'Home';
$content = '&lt;h1&gt;Ciao, mondo!&lt;/h1&gt;';

require __DIR__ . '/layout.php';</code></pre>

<h2>Riusa lo stesso layout per il sito statico</h2>
<p>La build PHP può salvare su disco lo stesso HTML che vedi durante lo sviluppo.</p>
<pre data-code-preview><code class="language-php">&lt;?php
$pages = [
    'index.html' =&gt; 'home.php',
    'contatti.html' =&gt; 'contatti.php',
];

foreach ($pages as $output =&gt; $view) {
    ob_start();
    require __DIR__ . '/layout.php';
    $html = ob_get_clean();

    file_put_contents(__DIR__ . '/dist/' . $output, $html);
}</code></pre>
<ul>
    <li>In locale, Apache esegue il codice PHP.</li>
    <li>Online, il servizio di hosting distribuisce i file HTML generati.</li>
</ul>

<h2>Documenta il risultato con immagini</h2>
<p>Una schermata a tutta larghezza rende leggibili le opzioni del pannello. Aprila per vedere i dettagli.</p>
<figure class="article-image">
    <a href="../../assets/00015/github-pages-branch.webp">
        <img src="../../assets/00015/github-pages-branch.webp" width="930" height="223" loading="lazy"
          alt="Impostazioni di pubblicazione di GitHub Pages con branch gh-pages e cartella root">
    </a>
    <figcaption>Impostazioni di pubblicazione di GitHub Pages.</figcaption>
</figure>

<div class="article-gallery" role="group" aria-label="Esempi di copertine per gli articoli">
    <figure>
        <a href="../../assets/00015/cover-github-pages.webp">
            <img src="../../assets/00015/cover-github-pages.webp" width="1440" height="810" loading="lazy"
              alt="Un ramo Git collegato a una finestra del browser">
        </a>
        <figcaption>Copertina della guida a GitHub Pages.</figcaption>
    </figure>
    <figure>
        <a href="../../assets/00015/cover-cloudflare-pages.webp">
            <img src="../../assets/00015/cover-cloudflare-pages.webp" width="1440" height="810" loading="lazy"
              alt="Una finestra del browser con una nuvola e una freccia di caricamento">
        </a>
        <figcaption>Copertina della guida a Cloudflare Pages.</figcaption>
    </figure>
</div>

<h2>Calcola le proporzioni di una copertina</h2>
<p>Se una copertina è larga 1.440 pixel, puoi ricavare l’altezza per un formato 16:9.</p>
<div class="math-display" tabindex="0" role="group" aria-label="Formula per l’altezza della copertina">
    <math display="block">
        <mi>h</mi><mo>=</mo><mn>1440</mn><mo>×</mo><mfrac><mn>9</mn><mn>16</mn></mfrac><mo>=</mo><mn>810</mn>
    </math>
</div>

<details>
    <summary>Come applicare la formula a una larghezza diversa</summary>
    <p>Moltiplica la larghezza della nuova immagine per 9 e dividi il risultato per 16. Il valore ottenuto è l’altezza
      in pixel.</p>
</details>
