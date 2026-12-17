# Gestire il sito

## Gestione

Apri `gestione.bat` con un doppio clic.

1. Il wizard chiede il messaggio, poi esegue `git add .`, `git commit -m` e `git push -u origin master`. Include tutte le modifiche, anche le bozze. Verifica prima di essere su master.
2. Genera il sito e pubblica su GitHub Pages solo se la build riesce.
3. Scegli la sezione e inserisci il titolo. Il wizard crea il file PHP, la cartella degli asset e la voce nel catalogo. Completa i testi, poi cambia `public_visible` da `false` a `true` nel catalogo per includere il contenuto nella prossima build.
4. Genera solo `dist/`. Le date non valide, i link interni interrotti e le risorse mancanti bloccano la build. Titoli e descrizioni mancanti producono un avviso.

Se sposti WAMP o cambi versione di PHP, aggiorna `PHP_EXE` in `gestione.ini` nella radice del progetto. Indica il percorso completo di `php.exe` senza virgolette e senza spazi attorno al segno di uguale.

## Flusso editoriale

Per riprendere in una nuova conversazione nel progetto scrivi «Procediamo con il prossimo argomento». Le istruzioni in `AGENTS.md` rimandano al piano e allo storico in `storage/editoriale/`. Il file `inventario.json` viene rigenerato alla creazione di una bozza e dopo la build. Raccoglie i servizi e i contenuti non tecnici. La visibilità indica l'inclusione prevista nella build, senza confermare la pubblicazione.

`storage/` rimane locale, fuori da Git e da dist. Se sposti il progetto, copia anche questa cartella per conservare le ricerche, il piano e lo storico. Le prove e i file temporanei vanno in `storage/tmp/`.

Nel comando 3 i tipi 5 e 6 creano rispettivamente uno strumento gratuito e una pagina commerciale specifica. Scegli il servizio principale e il titolo. Il wizard stampa l'URL di anteprima e crea la bozza con il collegamento al servizio. Per gli strumenti prepara anche `strumento.js`. Nel frammento PHP usa `<?= $asset('esempio.xlsx') ?>` per riferirti ai file della voce. Sono ammessi anche PDF e CSV. Per personalizzare l'invito finale usa la chiave facoltativa `call` nel catalogo.

Lo strumento compare in `/strumenti/<slug>/`. Il menu mostra Strumenti gratuiti quando almeno una voce è disponibile nella versione visualizzata. La pagina commerciale usa `/servizi/<slug>/` e si raggiunge dal servizio principale. Per entrambe puoi aggiungere `related` con i percorsi interni completi, slash finale incluso. Basta dichiarare ogni collegamento da un lato.

## Anteprima e build

L'anteprima WAMP è su [devblog_public.local:8002](http://devblog_public.local:8002/). Nel `.env` imposta `CONTACT_EMAIL` per attivare il pulsante di contatto. I link interni sono relativi.

Dal Prompt dei comandi:

```bat
cd /d "D:\SVL\web_site\php_devblog_public"
scripts\build.bat
```

`scripts\build.bat` usa il PHP indicato in `gestione.ini`. Una build riuscita sostituisce `dist/` e rimuove le pagine generate in precedenza. Pubblica solo `dist/`. L'indirizzo inserito in `CONTACT_EMAIL` sarà visibile nell'HTML pubblico.

## Home

Per selezionare un progetto o uno strumento aggiungi `'home_order' => 1,` nel relativo record. La Home mostra fino a tre elementi per gruppo, dal numero più basso. Ometti la chiave per escludere una voce. Per il blog compaiono automaticamente gli ultimi tre articoli. Le sezioni vuote e le bozze non compaiono nella Home pubblica.

Nel `.env` usa `SITE_NAME` per il marchio e `HOME_INTRO` per il testo introduttivo. I tre servizi e i prezzi sono in `app/services.php`. `CONTACT_EMAIL` abilita i contatti e `YOUTUBE_URL` il canale nel footer. Per cambiare il colore primario del sito modifica `--accent` in `public/assets/site.css`.

## Dove salvare i contenuti

| Sezione | Catalogo | File della pagina | Cartella degli asset |
| --- | --- | --- | --- |
| Strumenti | `content/strumenti/_catalog.php` | `content/strumenti/<id>-<slug>.php` | `public/assets/strumenti/<id>/` |
| Pagine commerciali | `content/soluzioni/_catalog.php` | `content/soluzioni/<id>-<slug>.php` | `public/assets/soluzioni/<id>/` |
| Blog | `content/blog/_catalog.php` | `content/blog/<id>-<slug>.php` | `public/assets/blog/<id>/` |
| Blog tecnico | `content/blog-tecnico/_catalog.php` | `content/blog-tecnico/<id>-<slug>.php` | `public/assets/blog-tecnico/<id>/` |
| Progetti | `content/progetti/_catalog.php` | `content/progetti/<id>-<slug>.php` | `public/assets/progetti/<id>/` |
| Progetti tecnici | `content/progetti-tecnici/_catalog.php` | `content/progetti-tecnici/<id>-<slug>.php` | `public/assets/progetti-tecnici/<id>/` |

Ogni catalogo ha una numerazione indipendente. Per una nuova voce usa il numero successivo all’ID più alto del catalogo della sezione e scrivilo come stringa di cinque cifre, per esempio `'00002'`. Lo stesso ID può comparire in sezioni diverse. Il nome del file combina l’ID e lo slug. Per esempio, `content/blog/00002-nuovo-articolo.php` corrisponde all’URL `/blog/nuovo-articolo/`.

Per i progetti commerciali usa `content/progetti/00001-progetto-di-test.php` come modello. Compila `description`, `problem`, `solution` e `features`. Puoi aggiungere `screenshots` (nome file associato alla didascalia), `video` (URL), `url` e `linkLabel` per la demo. Per i progetti tecnici usa il modello `content/progetti-tecnici/00001-zampgui.php`.

Nel catalogo di un progetto puoi sostituire `'media' => 'tools'` con `'media' => 'screen', 'image' => 'anteprima.webp', 'imageAlt' => 'Descrizione'`. Per collegare articoli e progetti aggiungi a una sola voce `'related' => ['/blog/slug-articolo/']`. Il collegamento è reciproco. Per collegare un servizio usa `'service' => 'applicazioni-web-su-misura'`, `realizzazione-siti-web` o `integrazione-intelligenza-artificiale`. I collegamenti alle bozze restano locali.

Registra lo slug come chiave in `_catalog.php` della stessa sezione e indica ID, titolo e data. Per gli articoli usa `featuredImage`, per i progetti usa `media`. Usa `date` nel formato `YYYY-MM-DD` per l’ordinamento. `BLOG_PER_PAGE` imposta quante voci mostrare per pagina negli elenchi paginati.

L’articolo e il progetto di test si vedono nell’anteprima PHP. La build li esclude da `dist/`.

## SEO e sitemap

La pagina Chi sono contiene il nome completo, ha `noindex` ed è esclusa dalla sitemap. A parità di data le voci sono ordinate per ID decrescente.

Prima di pubblicare, imposta `SITE_URL` nel `.env` con l'indirizzo pubblico completo, ad esempio `https://blog.esempio.it` oppure `https://utente.github.io/repo`. La build usa quel valore per i canonical, le anteprime social e gli URL assoluti di `dist/sitemap.xml`. Genera sempre `dist/robots.txt` e aggiunge il link alla sitemap quando `SITE_URL` è configurato.

Su un dominio dedicato, `robots.txt` è raggiungibile alla radice del dominio. Su GitHub Pages sotto `/repo/`, il file pubblicato nella sottocartella non controlla il crawling dell'host. In quel caso invia la sitemap direttamente in Search Console. [Documentazione Google](https://developers.google.com/search/docs/crawling-indexing/sitemaps/build-sitemap)

Per personalizzare il titolo o la descrizione SEO di un articolo o progetto, aggiungi `'seo' => ['title' => 'Titolo SEO', 'description' => 'Descrizione SEO']` alla sua voce in `_catalog.php`. I metadati della Home sono in `app/seo.php`.

Quando aggiorni in modo significativo un articolo o un progetto, aggiungi o modifica `'updated' => 'YYYY-MM-DD'` nel relativo catalogo. La sitemap usa quel valore come `<lastmod>` e in assenza di `updated` usa la data `date`. Per la Home aggiorna `lastModified` in `app/site.php`. Gli elenchi restano nella sitemap senza `<lastmod>`.

## Aggiungere un articolo

1. Salva il corpo come `<id>-<slug>.php` in `content/blog/` o `content/blog-tecnico/`, come frammento HTML in UTF-8. Il sito genera il titolo `h1`, l'indice dagli `h2` (anche dagli `h3` se abilitati nel `.env`) e il pulsante di copia sui blocchi `<pre><code>`.
2. Nel file `_catalog.php` della stessa cartella aggiungi il record qui sotto. Usa il prossimo ID della sezione e riporta come chiave lo slug che segue il prefisso numerico nel nome del file. Lo slug può usare lettere minuscole ASCII, numeri e trattini tra le parole. La data determina l’ordine del blog.
3. Apri [l'anteprima locale dell'articolo](http://devblog_public.local:8002/blog/nuovo-articolo/) sostituendo sezione e slug con quelli effettivi. Controlla indice, immagini, link e copia del codice. Se usi la modalità compatta, verifica anche la modale e la copia da entrambi i punti.
4. Dal Prompt dei comandi, nella radice del progetto, committa i sorgenti, fai il push e poi pubblica. Il deploy parte quando la build riesce.

```php
'nuovo-articolo' => [
    'id' => '00002',
    'title' => 'Titolo dell’articolo',
    'description' => 'Breve descrizione per il Blog e la SEO.',
    'date' => 'YYYY-MM-DD',
    'featuredImage' => [
        'file' => 'cover.webp',
        'alt' => '',
    ],
],
```

```bat
git add .
git commit -m "Aggiunge nuovo articolo"
git push
scripts\build.bat && scripts\deploy-github.bat
```

Per un articolo del Blog con ID `00002`, salva immagini e download in `public/assets/blog/00002/`. Un articolo del Blog tecnico con lo stesso ID usa `public/assets/blog-tecnico/00002/`. Nel corpo usa `<?= $asset('schema.webp') ?>` negli attributi `src` e `href`. La radice comune è la costante `ASSET_ROOT` in `app/assets.php`. Mantieni lo stesso ID quando aggiorni l’articolo. Per conservare il link a una sezione anche se cambi il testo del titolo, assegna un attributo HTML `id` esplicito al titolo.

Per tenere un articolo o progetto solo nell’anteprima locale, aggiungi `'public_visible' => false` al suo record in `_catalog.php`. La build esclude la pagina, la sua voce nell’elenco e nella sitemap e la sua cartella numerata degli asset. Le voci senza questa chiave sono pubbliche.

Per attivare l’indice laterale su desktop, aggiungi `'sticky_toc' => true` al record dell’articolo. L’indice appare a lato quando l’indice iniziale esce dalla vista. Evidenzia la sezione corrente e mostra gli H3 della sezione in lettura. L’impostazione `BLOG_TOC_INCLUDE_H3` continua a regolare l’indice a inizio articolo.

Per aggiungere un’icona a un link o pulsante con testo, usa `<span class="icon icon-download" aria-hidden="true"></span>` dentro il controllo. Gli SVG e le classi di `icons.css` sono in `public/assets/icons/`. Se il controllo ha solo un’icona, assegna al controllo un `aria-label` che descrive l’azione.

Per una copertina, salva un'immagine preferibilmente 16:9 nella cartella numerata dell'articolo. Nel catalogo indica solo il nome del file:

```php
'featuredImage' => ['file' => 'copertina.webp', 'alt' => 'Descrizione della copertina'],
```

Il blog e l'articolo mostrano la copertina in un riquadro 16:9. Se ometti la chiave, viene usata `public/assets/cover-default.webp`. Usa `'alt' => ''` per un'immagine puramente decorativa.

Per cambiare la foto della Home, aggiorna `public/assets/profilo.webp` e, se cambiano le dimensioni, gli attributi dell'immagine in `app/views/home.php`.

### Prompt per scrivere un articolo con un LLM

Incolla il prompt nella conversazione in cui hai svolto il lavoro. Per il Blog tecnico sostituisci “articolo” con “articolo tecnico” nella prima frase.

```text
Ora scrivi un articolo per il mio sito. L’articolo parlerà di [argomento].
Usa il lavoro fatto in questa conversazione. Scrivi in italiano semplice e concreto,
senza ripetizioni, dati privati o risultati inventati. Per un articolo tecnico includi
prerequisiti, passaggi, codice completo dei file pertinenti e verifiche.

Restituisci tre blocchi separati.

1. Voce PHP del catalogo. Proponi uno slug minuscolo con trattini, titolo e descrizione.
   'slug-articolo' => [
       'id' => 'ID_ARTICOLO', 'date' => 'YYYY-MM-DD', 'public_visible' => false,
       'title' => '...', 'description' => '...',
       'featuredImage' => ['file' => 'copertina.webp', 'alt' => '...'],
   ],

2. Prompt in inglese per una copertina vettoriale minimale, senza testo.
   Non indicare le proporzioni nel prompt.

3. Articolo in HTML, senza h1, indice, CSS o JavaScript. Usa p, h2, h3, liste e tabelle.
   Per il codice usa <pre><code> oppure <pre data-code-preview><code> per i file lunghi.
   Conserva i rientri e codifica &, < e > come &amp;, &lt; e &gt; nel codice.
   Per immagini e allegati disponibili usa <?= $asset('nome-file.ext') ?> in src o href.

Lascia ID e data come segnaposto. Usa sintassi PHP valida e proteggi gli apostrofi.
Ogni riga del sorgente deve avere al massimo 120 caratteri, rientri compresi.
Vai a capo tra le parole o tra gli attributi HTML. In PHP dividi i testi lunghi in stringhe
concatenate con il punto, conservando gli spazi. Solo gli esempi di codice nel contenuto
sono esclusi dal limite e mantengono le righe originali.
```

### Prompt per scrivere un progetto con un LLM

Incolla il prompt nella conversazione in cui il modello ha realizzato il progetto. Per Progetti tecnici sostituisci “scheda progetto” con “scheda progetto tecnico” nella prima frase.

```text
Ora prepara la scheda progetto per il mio sito. Basati su ciò che hai appena realizzato
in questa conversazione. Scrivi in italiano semplice e concreto. Descrivi solo le funzioni
realizzate, specifica se è una demo e ometti dati privati e credenziali.

Restituisci due blocchi PHP. Usa testo semplice, senza HTML o Markdown nei valori.

1. Voce del catalogo. Proponi uno slug minuscolo con trattini e inserisci il titolo.
   'slug-progetto' => [
       'id' => 'ID_PROGETTO', 'date' => 'YYYY-MM-DD', 'public_visible' => false,
       'title' => '...', 'media' => 'tools',
   ],

2. File PHP completo della scheda.
   <?php
   return [
       'description' => '...',
       'problem' => '...',
       'solution' => '...',
       'features' => ['...', '...'],
   ];

Per una scheda progetto tecnico mantieni description e sostituisci problem, solution
e features con 'details' => ['...', '...'], un paragrafo per elemento su requisiti e uso.
Se conosci il link pubblico, aggiungi url e linkLabel nel secondo blocco.
Lascia ID e data come segnaposto. Usa sintassi PHP valida e proteggi gli apostrofi.
Ogni riga del sorgente deve avere al massimo 120 caratteri, rientri compresi.
Vai a capo tra le parole o tra gli attributi HTML. In PHP dividi i testi lunghi in stringhe
concatenate con il punto, conservando gli spazi. Solo gli esempi di codice nel contenuto
sono esclusi dal limite e mantengono le righe originali.
```

### Come inserire e verificare il risultato

1. Crea la bozza con la voce 3 di `gestione.bat`. Conserva ID, slug, data, visibilità ed eventuali opzioni e collegamenti già presenti. Sostituisci i segnaposto del modello con i valori della bozza. Aggiorna la sola voce in `content/<sezione>/_catalog.php` e il contenuto del relativo file `<id>-<slug>.php`. Se aggiorni una voce esistente, mantieni i suoi riferimenti. Salva i file PHP in UTF-8 senza BOM.
2. Copia le risorse in `public/assets/<sezione>/<id>/`. Per gli articoli crea la copertina e attiva `featuredImage` quando il file esiste. Il sito controlla le copertine anche per le bozze. Senza questa chiave usa l’immagine predefinita.
3. Controlla i due file con `scripts\php.bat -l percorso-del-file.php`. Apri `http://devblog_public.local:8002/<sezione>/<slug>/` e verifica anche la scheda nell’elenco, le immagini, i download e i collegamenti.
4. Per includere la voce nella build imposta `'public_visible' => true` e lancia `scripts\build.bat`. Con `false` la voce resta in anteprima locale. La build non esegue il deploy.

## Pubblicazione

Le due procedure sono indipendenti. Scegline una e parti dalla build locale in `dist/`. Cloudflare Pages Direct Upload usa il tuo account Cloudflare e i file generati localmente.

### GitHub Pages

Il remoto `origin` deve puntare a [pablodevhub/pablodevblog](https://github.com/pablodevhub/pablodevblog). Dal Prompt dei comandi, nella radice del progetto:

```bat
scripts\build.bat && scripts\deploy-github.bat
```

`scripts\build.bat` genera `dist/`. `scripts\deploy-github.bat` usa Node.js e sincronizza il branch `gh-pages` con i file statici, incluso `.nojekyll`. Lo script mantiene anche il file `CNAME` con `pabloserviziweb.com`. I sorgenti restano sul branch principale.

La configurazione del repository si fa una volta sola in **Settings → Pages**. Scegli **Deploy from a branch**, poi `gh-pages` e **/(root)**. In **Custom domain**, salva `pabloserviziweb.com`. Il record DNS CNAME punta a `pablodevhub.github.io`. Quando GitHub prepara il certificato, attiva **Enforce HTTPS**. Se cambi dominio, aggiorna il DNS, **Custom domain**, `SITE_URL` nel `.env`. Il deploy ricava il CNAME da questo valore. [Configurazione del dominio GitHub Pages](https://docs.github.com/en/pages/configuring-a-custom-domain-for-your-github-pages-site/managing-a-custom-domain-for-your-github-pages-site)

### Cloudflare Pages

Il progetto di prova `pablo-degradi-devblog` è stato creato nel pannello come Pages Direct Upload, pubblicato con Wrangler sul branch di produzione `main`, verificato sul dominio `pages.dev` e poi rimosso. I passaggi sono documentati anche nell'articolo locale su Cloudflare Pages.

Per ripetere la procedura con un nuovo progetto, esegui i primi due comandi una volta. Completa l'autenticazione nel browser e sostituisci `nome-progetto` con il nome scelto.

```bat
npx.cmd --yes wrangler login
npx.cmd --yes wrangler pages project create nome-progetto --production-branch main
```

Per pubblicare e verificare ogni aggiornamento, dalla radice del progetto:

```bat
scripts\build.bat && npx.cmd --yes wrangler pages deploy dist --project-name nome-progetto --branch main
npx.cmd --yes wrangler pages deployment list --project-name nome-progetto --environment production
```

[Cloudflare Pages Direct Upload](https://developers.cloudflare.com/pages/get-started/direct-upload/)
