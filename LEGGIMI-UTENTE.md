# Gestire il sito

## Anteprima e build

L'anteprima WAMP è su [devblog_public.local:8002](http://devblog_public.local:8002/). Nel `.env` imposta `CONTACT_EMAIL` per attivare «Scrivimi». I link interni sono relativi.

Dal Prompt dei comandi:

```bat
cd /d "D:\SVL\web_site\php_devblog_public"
build.bat
```

`build.bat` usa il PHP attivo in WAMP portable. Una build riuscita sostituisce `dist/` e rimuove le pagine generate in precedenza. Pubblica solo `dist/`. L'indirizzo inserito in `CONTACT_EMAIL` sarà visibile nell'HTML pubblico.

## Home e progetti

Nel `.env` usa `SITE_NAME` per il nome pubblico del sito, `HOME_INTRO` per la descrizione e `HOME_SERVICES` per i servizi. Separa i servizi con `|`. `CONTACT_EMAIL` imposta il pulsante email. Usa `LINKEDIN_URL`, `YOUTUBE_URL` e `YOUTUBE_RESOURCES_URL` per inserire i link esterni. Lascia una destinazione vuota per mostrare la relativa voce inattiva. Per cambiare il colore primario del sito modifica `--accent` in `public/assets/site.css`.

Le card della pagina Progetti si modificano in `app/projects.php`. Salva le immagini delle card in `public/assets/`.

## SEO e sitemap

Prima di pubblicare, imposta `SITE_URL` nel `.env` con l'indirizzo pubblico completo, ad esempio `https://blog.esempio.it` oppure `https://utente.github.io/repo`. La build usa quel valore per i canonical, le anteprime social e gli URL assoluti di `dist/sitemap.xml`. Genera sempre `dist/robots.txt` e aggiunge il link alla sitemap quando `SITE_URL` è configurato.

Su un dominio dedicato, `robots.txt` è raggiungibile alla radice del dominio. Su GitHub Pages sotto `/repo/`, il file pubblicato nella sottocartella non controlla il crawling dell'host. In quel caso invia la sitemap direttamente in Search Console. [Documentazione Google](https://developers.google.com/search/docs/crawling-indexing/sitemaps/build-sitemap)

Per modificare il titolo SEO o la descrizione di una pagina o di un articolo, usa `app/seo.php`. Per gli articoli nuovi, il catalogo in `app/blog.php` fornisce titolo e descrizione di base.

Quando aggiorni in modo significativo un articolo, aggiungi o modifica `'updated' => 'YYYY-MM-DD'` nel suo record in `app/blog.php`. La sitemap la usa come `<lastmod>` e in assenza di `updated` usa la data di pubblicazione `date`. Per Home e Progetti aggiorna `lastModified` in `app/site.php`. Le pagine prive di una data editoriale, come l'elenco del blog, restano nella sitemap senza `<lastmod>`.

## Aggiungere un articolo

1. Salva il corpo come `content/articoli/nuovo-articolo.php` in UTF-8, come frammento HTML. Il sito genera il titolo `h1`, l'indice dagli `h2` (anche dagli `h3` se abilitati nel `.env`) e il pulsante di copia sui blocchi `<pre><code>`.
2. Nel `$catalog` di `app/blog.php` aggiungi il record qui sotto. Usa come `id` il prossimo numero libero a cinque cifre, con gli zeri iniziali. Lo slug deve coincidere con il nome del file senza estensione e può usare solo lettere minuscole ASCII, numeri e trattini tra le parole. La data determina l'ordine del blog. Per un titolo o una descrizione SEO dedicati, usa lo stesso slug in `app/seo.php`.
3. Apri [l'anteprima locale dell'articolo](http://devblog_public.local:8002/blog/nuovo-articolo/) sostituendo `nuovo-articolo` con lo slug effettivo. Controlla indice, immagini, link e copia del codice. Se usi la modalità compatta, verifica anche la modale e la copia da entrambi i punti.
4. Dal Prompt dei comandi, nella radice del progetto, committa i sorgenti, fai il push e poi pubblica. Il deploy parte quando la build riesce.

```php
'nuovo-articolo' => [
    'id' => '00005',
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
build.bat && deploy-github.bat
```

Per un articolo con ID `00005`, salva immagini e altri asset in `public/assets/00005/`. Nel corpo HTML usa `../../assets/00005/schema.webp` sia in `src` sia nel link `href` che apre l’immagine. Mantieni lo stesso ID quando aggiorni l'articolo. Per conservare il link a una sezione anche se cambi il testo del titolo, assegna un attributo HTML `id` esplicito al titolo.

Per tenere un articolo solo nell’anteprima locale, aggiungi `'public_visible' => false` al suo record in `app/blog.php`. La build esclude la pagina, la sua voce nel blog e nella sitemap e la sua cartella numerata degli asset. Gli articoli senza questa chiave sono pubblici.

Per attivare l’indice laterale su desktop, aggiungi `'sticky_toc' => true` al record dell’articolo. L’indice appare a lato quando l’indice iniziale esce dalla vista. Evidenzia la sezione corrente e mostra gli H3 della sezione in lettura. L’impostazione `BLOG_TOC_INCLUDE_H3` continua a regolare l’indice a inizio articolo.

Per aggiungere un’icona a un link o pulsante con testo, usa `<span class="icon icon-download" aria-hidden="true"></span>` dentro il controllo. Gli SVG e le classi di `icons.css` sono in `public/assets/icons/`. Se il controllo ha solo un’icona, assegna al controllo un `aria-label` che descrive l’azione.

Per una copertina, salva un'immagine preferibilmente 16:9 nella cartella numerata dell'articolo. Nel catalogo indica solo il nome del file:

```php
'featuredImage' => ['file' => 'copertina.webp', 'alt' => 'Descrizione della copertina'],
```

Il blog e l'articolo mostrano la copertina in un riquadro 16:9. Se ometti la chiave, viene usata `public/assets/cover-default.webp`. Usa `'alt' => ''` per un'immagine puramente decorativa.

Per cambiare la foto della Home, aggiorna `public/assets/profilo.webp` e, se cambiano le dimensioni, gli attributi dell'immagine in `app/views/home.php`.

### Prompt per scrivere un articolo con un LLM

```text
Scrivi ora un articolo pratico in italiano che spiega appunto ......
Mantieni un approccio pratico e anonimizza eventuali credenziali, indirizzi privati e dati personali.
Scrivi il codice dei files per intero e non solo a blocchi, usando il controllo code opportuno

Restituisci due blocchi separati:
1. Una voce per il catalogo PHP nel formato:
   'slug-articolo' => [
       'id' => 'ID_ARTICOLO',
       'title' => 'Titolo dell’articolo',
       'description' => 'Breve descrizione per il blog e i motori di ricerca.',
       'date' => 'YYYY-MM-DD',
       'featuredImage' => [
            'file' => 'cover.webp',
            'alt' => '',
        ],
   ],
   Usa uno slug con lettere minuscole ASCII, numeri e trattini. Usa l’ID di cinque cifre fornito, per esempio 00005, al posto di ID_ARTICOLO. Se l’ID non è fornito, lascia ID_ARTICOLO nel catalogo e nei percorsi degli asset. Se la data non è fornita, lascia YYYY-MM-DD.
2. un prompt in inglese che utilizzerò per creare la cover per l'articolo. La cover sarà in 16:9 (non specificare aspect ratio nel prompt) e scrivi il prompt in inglese. L'immagine avrà uno stile minimale e vettoriale
3. Il corpo dell’articolo come frammento HTML. Ometti h1, indice, html, head, body, PHP eseguibile, JavaScript e CSS.
   Tieni le righe del sorgente HTML entro 120 caratteri, rientro compreso.
   I blocchi <pre><code> e <pre data-code-preview><code> sono esclusi da questo limite.
   Conserva nei blocchi di codice la formattazione originale, inclusi rientri e ritorni a capo.
   Vai a capo tra le parole del testo e, per i tag lunghi, tra un attributo e l’altro.
   Mantieni interi gli URL e i valori degli attributi.

Tag ammessi per la pubblicazione:
- Testo e struttura: p, div, span, h2, h3, strong, em, b, i, mark, small, sub, sup, br, hr, a, blockquote.
- Liste: ul, ol, li, dl, dt, dd.
- Icone: usa <span class="icon icon-download" aria-hidden="true"></span> per un download e mantieni un testo visibile sul link.
- Tabelle: table, caption, thead, tbody, tfoot, tr, th, td. Usa scope="col" o scope="row" per le intestazioni.
- Codice: pre, code, kbd, samp. Usa <pre><code>…</code></pre> per mostrare tutto il blocco con il pulsante di copia. Per gli esempi lunghi usa <pre data-code-preview><code>…</code></pre> e inserisci comunque tutto il codice nel tag code. Oltre 8 righe il sito mostra le prime 8 e aggiunge le icone per copiare tutto e aprire il codice completo in una modale. La modale ha le icone per copiare e chiudere. In entrambe le modalità scrivi &, < e > nel codice come &amp;, &lt; e &gt;.
- Immagini: figure, figcaption, img, a, div. Usa immagini disponibili in public/assets/ID_ARTICOLO/, con URL ../../assets/ID_ARTICOLO/nome.webp, alt e dimensioni originali. Per una singola immagine a tutta larghezza con modale, usa <figure class="article-image"><a href="../../assets/ID_ARTICOLO/nome.webp"><img src="../../assets/ID_ARTICOLO/nome.webp" width="..." height="..." alt="..."></a><figcaption>...</figcaption></figure>. Per una galleria, inserisci più figure con lo stesso schema (senza la classe article-image) dentro <div class="article-gallery" role="group" aria-label="...">. Il sito crea i controlli della modale.
- Formule MathML: math, mrow, mi, mn, mo, mtext, mfrac, msqrt, mroot, msup, msub, msubsup, munder, mover, munderover, mtable, mtr, mtd. Per le formule in linea usa <math>. Per le formule in blocco usa <div class="math-display" tabindex="0" role="group" aria-label="Formula"><math display="block">…</math></div>.
- Sezioni espandibili: details, summary. Esempio: <details><summary>Testo della sezione</summary><p>Contenuto.</p></details>. Aggiungi open a details solo se la sezione deve partire aperta.
```

## Pubblicazione

Le due procedure sono indipendenti. Scegline una e parti dalla build locale in `dist/`. Cloudflare Pages Direct Upload usa il tuo account Cloudflare e i file generati localmente.

### GitHub Pages

Il remoto `origin` deve puntare a [pablodevhub/pablodevblog](https://github.com/pablodevhub/pablodevblog). Dal Prompt dei comandi, nella radice del progetto:

```bat
build.bat && deploy-github.bat
```

`build.bat` genera `dist/`. `deploy-github.bat` usa Node.js e sincronizza il branch `gh-pages` con i file statici, incluso `.nojekyll`. Lo script mantiene anche il file `CNAME` con `pablodevblog.pubcloud.net`. I sorgenti restano sul branch principale.

La configurazione del repository si fa una volta sola in **Settings → Pages**. Scegli **Deploy from a branch**, poi `gh-pages` e **/(root)**. In **Custom domain**, salva `pablodevblog.pubcloud.net`. Il record DNS CNAME punta a `pablodevhub.github.io`. Quando GitHub prepara il certificato, attiva **Enforce HTTPS**. Se cambi dominio, aggiorna il DNS, **Custom domain**, `SITE_URL` nel `.env` e l'opzione `--cname` nel BAT. [Configurazione del dominio GitHub Pages](https://docs.github.com/en/pages/configuring-a-custom-domain-for-your-github-pages-site/managing-a-custom-domain-for-your-github-pages-site)

### Cloudflare Pages

Il progetto di prova `pablo-degradi-devblog` è stato creato nel pannello come Pages Direct Upload, pubblicato con Wrangler sul branch di produzione `main`, verificato sul dominio `pages.dev` e poi rimosso. I passaggi sono documentati anche nell'articolo locale su Cloudflare Pages.

Per ripetere la procedura con un nuovo progetto, esegui i primi due comandi una volta. Completa l'autenticazione nel browser e sostituisci `nome-progetto` con il nome scelto.

```bat
npx.cmd --yes wrangler login
npx.cmd --yes wrangler pages project create nome-progetto --production-branch main
```

Per pubblicare e verificare ogni aggiornamento, dalla radice del progetto:

```bat
build.bat && npx.cmd --yes wrangler pages deploy dist --project-name nome-progetto --branch main
npx.cmd --yes wrangler pages deployment list --project-name nome-progetto --environment production
```

[Cloudflare Pages Direct Upload](https://developers.cloudflare.com/pages/get-started/direct-upload/)
