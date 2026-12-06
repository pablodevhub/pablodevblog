<p>Quando più pagine condividono la stessa struttura, un <strong>layout comune</strong> permette di aggiornare menu e footer da un solo file.</p>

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
<ul>
    <li>In locale, Apache esegue il codice PHP.</li>
    <li>Online, il servizio di hosting distribuisce i file HTML generati.</li>
</ul>
