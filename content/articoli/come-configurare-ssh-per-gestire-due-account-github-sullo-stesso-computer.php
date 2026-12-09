
<p>Se hai due account GitHub - ad esempio uno personale e uno aziendale - e provi a 
    configurarli entrambi nel file <strong>~/.ssh/config</strong> in questo modo, avrai un problema:</p>

<pre><code>Host github.com
    User git
    HostName github.com
    IdentityFile "C:\Users\marco\.ssh\github_lavoro"

Host github.com
    User git
    HostName github.com
    IdentityFile "C:\Users\marco\.ssh\github_personale"</code></pre>

<p>SSH legge il file dall'alto verso il basso e si ferma al 
    <strong>primo blocco</strong> che corrisponde all'host cercato. 
    Il secondo account viene ignorato.</p>

<h2>La soluzione: usare alias diversi</h2>

<p>Basta assegnare un nome alias al secondo blocco. L'alias è arbitrario, 
    ma deve essere diverso da <strong>github.com</strong>. 
    La riga <strong>HostName</strong> si occuperà comunque di 
    puntare al server corretto.</p>

<pre><code>Host github.com
    User git
    HostName github.com
    PreferredAuthentications publickey
    IdentityFile "C:\Users\marco\.ssh\github_lavoro"

Host github-personale
    User git
    HostName github.com
    PreferredAuthentications publickey
    IdentityFile "C:\Users\marco\.ssh\github_personale"</code></pre>

<h2>Verificare che funzioni</h2>

<p>Testa la connessione per entrambi gli account:</p>

<pre><code>ssh -T git@github.com
# Hi marco-lavoro! You've successfully authenticated...

ssh -T git@github-personale
# Hi marco-personale! You've successfully authenticated...</code></pre>

<h2>Usare il secondo account nei repository</h2>

<p>Ogni volta che lavori con un repo del secondo account, devi usare 
    l'alias al posto di <code>github.com</code> nell'URL remoto.</p>

<p>Clonare un nuovo repository:</p>

<pre><code>git clone git@github-personale:marco-personale/mio-progetto.git</code></pre>

<p>Aggiornare un repository già clonato:</p>

<pre><code>git remote set-url origin git@github-personale:marco-personale/mio-progetto.git</code></pre>

<p>Puoi verificare l'URL remoto attuale con:</p>

<pre><code>git remote -v</code></pre>

<h2>Attenzione: HTTPS vs SSH</h2>

<p>C'è un caso in cui tutto quanto visto finora non funziona: quando il remote 
    del repository usa HTTPS invece di SSH.</p>

<p>Verifica il protocollo con <code>git remote -v</code>. Se l'output assomiglia a questo:</p>

<pre><code>origin  https://github.com/marco-personale/mio-progetto.git (fetch)
origin  https://github.com/marco-personale/mio-progetto.git (push)</code></pre>

<p>significa che Git sta usando HTTPS, e il file <code>~/.ssh/config</code> 
viene completamente ignorato. Non importa quanto tu abbia configurato gli alias 
SSH: il push andrà sempre sull'account sbagliato.</p>

<p>La soluzione è convertire il remote da HTTPS a SSH:</p>

<pre><code>git remote set-url origin git@github-personale:marco-personale/mio-progetto.git</code></pre>

<p>Verifica che la modifica sia andata a buon fine:</p>

<pre><code>git remote -v
# origin  git@github-personale:marco-personale/mio-progetto.git (fetch)
# origin  git@github-personale:marco-personale/mio-progetto.git (push)</code></pre>

<p>Da questo momento <code>git push</code> userà SSH con la chiave corretta del secondo account.</p>

<p>Il primo account continua a funzionare esattamente come prima, senza modifiche ai repository esistenti.</p>
