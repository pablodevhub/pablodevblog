# Gestire il sito

## Gestione

Apri `gestione.bat` con un doppio clic.

- **1** Chiede il messaggio, poi esegue `git add .`, commit e push su `origin/master`. Include anche le bozze.
- **2** Genera il sito e pubblica su GitHub Pages solo se la build riesce.
- **4** Genera solo `dist/`. Date errate, link interrotti o risorse mancanti bloccano la build.
- **0** Esce.

Se sposti WAMP o cambi versione di PHP, aggiorna `PHP_EXE` in `gestione.ini` nella radice del progetto. Indica il percorso completo di `php.exe` senza virgolette e senza spazi attorno al segno di uguale.

## Flusso editoriale

Per riprendere in una nuova conversazione nel progetto scrivi «Procediamo con il prossimo argomento». Le istruzioni in `AGENTS.md` rimandano al piano e allo storico in `storage/editoriale/`. Il file `inventario.json` viene rigenerato dopo la build. Raccoglie i servizi e i contenuti non tecnici. La visibilità indica l'inclusione prevista nella build, senza confermare la pubblicazione.

`storage/` rimane locale, fuori da Git e da dist. Se sposti il progetto, copia anche questa cartella per conservare le ricerche, il piano e lo storico. Le prove e i file temporanei vanno in `storage/tmp/`.

Per strumenti e pagine commerciali crea una voce nel rispettivo catalogo e indica il servizio in `service`.
Nel frammento PHP usa `<?= $asset('esempio.xlsx') ?>` per i file della voce. Per personalizzare
l'invito finale usa la chiave facoltativa `call`. Aggiungi `strumento.js` se lo strumento richiede JavaScript.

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

Per selezionare un progetto o uno strumento aggiungi `'home_order' => 1,` nel relativo record. La Home mostra fino a tre elementi per gruppo, dal numero più basso. Ometti la chiave per escludere una voce. Per il blog compaiono automaticamente gli ultimi tre contenuti di categoria `article`. Le sezioni vuote e le bozze non compaiono nella Home pubblica.

Nel `.env` usa `SITE_NAME` per il marchio e `HOME_INTRO` per il testo introduttivo. I tre servizi e i prezzi sono in `app/services.php`. `CONTACT_EMAIL` abilita i contatti e `YOUTUBE_URL` il canale nel footer. Per cambiare il colore primario del sito modifica `--accent` in `public/assets/site.css`.

## Dove salvare i contenuti

| Sezione | Catalogo | File della pagina | Cartella degli asset |
| --- | --- | --- | --- |
| Strumenti | `content/strumenti/_catalog.php` | `content/strumenti/<id>-<slug>.php` | `public/assets/strumenti/<id>/` |
| Pagine commerciali | `content/soluzioni/_catalog.php` | `content/soluzioni/<id>-<slug>.php` | `public/assets/soluzioni/<id>/` |
| Tutti gli articoli | `content/blog/_catalog.php` | `content/blog/<id>-<slug>.php` | `public/assets/blog/<id>/` |

### Un catalogo per articoli e progetti

Ogni voce del blog richiede una sola `category`. Il corpo è sempre HTML libero in un file PHP.

| Categoria | Dove compare | Indirizzo della pagina |
| --- | --- | --- |
| `article` | Blog | `/blog/<slug>/` |
| `technical` | Articoli tecnici nel footer | `/blog-tecnico/<slug>/` |
| `project` | Blog e Progetti | `/blog/<slug>/` |

Per presentare un sito o un'app che hai realizzato scegli `project`. Per una guida destinata ai programmatori
scegli `technical`. Tra `article` e `project` puoi cambiare categoria senza cambiare URL.
I progetti hanno un invito al contatto automatico se hai configurato l'email.

La pagina **Progetti tecnici** usa l'elenco in `app/technical-projects.php`. Per aggiungere una scheda
copia una voce sostituendo la chiave, il titolo, la descrizione, l'URL esterno e il testo del pulsante.
Con `media` impostato a `tools` basta l'icona predefinita. Con `screen` o `icon` aggiungi `image`
(percorso relativo a `public/assets/`) e `imageAlt`. I tre indirizzi storici rimandano alle schede.
Per una nuova scheda non occorrono un articolo, un ID o una pagina di dettaglio.

## SEO e sitemap

La pagina Chi sono contiene il nome completo, ha `noindex` ed è esclusa dalla sitemap. A parità di data le voci sono ordinate per ID decrescente.

Prima di pubblicare, imposta `SITE_URL` nel `.env` con l'indirizzo pubblico completo, ad esempio `https://blog.esempio.it` oppure `https://utente.github.io/repo`. La build usa quel valore per i canonical, le anteprime social e gli URL assoluti di `dist/sitemap.xml`. Genera sempre `dist/robots.txt` e aggiunge il link alla sitemap quando `SITE_URL` è configurato.

Su un dominio dedicato, `robots.txt` è raggiungibile alla radice del dominio. Su GitHub Pages sotto `/repo/`, il file pubblicato nella sottocartella non controlla il crawling dell'host. In quel caso invia la sitemap direttamente in Search Console. [Documentazione Google](https://developers.google.com/search/docs/crawling-indexing/sitemaps/build-sitemap)

Per personalizzare il titolo o la descrizione SEO di un articolo o progetto, aggiungi `'seo' => ['title' => 'Titolo SEO', 'description' => 'Descrizione SEO']` alla sua voce in `_catalog.php`. I metadati della Home sono in `app/seo.php`.

Quando aggiorni in modo significativo un articolo o un progetto, aggiungi o modifica `'updated' => 'YYYY-MM-DD'` nel relativo catalogo. La sitemap usa quel valore come `<lastmod>` e in assenza di `updated` usa la data `date`. Per la Home aggiorna `lastModified` in `app/site.php`. Gli elenchi restano nella sitemap senza `<lastmod>`.

## Aggiungere un articolo o un progetto

1. Apri `content/blog/_catalog.php`. Prendi l'ID più alto, incluse le bozze, e aggiungi uno.
   Usa cinque cifre. Dopo `00038` viene `00039`. Gli ID sono condivisi fra le tre categorie.
2. Inserisci la voce in cima al catalogo. Usa la data di creazione in formato `YYYY-MM-DD`.
   A parità di data l'ID maggiore indica il contenuto più recente. Per le revisioni conserva ID e data
   e usa `updated`. Il sito controlla che gli ID seguano l'ordine cronologico.
3. Scegli uno slug unico con lettere minuscole ASCII, cifre e trattini. Salva il corpo in UTF-8 senza BOM.
   Per esempio, con ID `00039` e slug `agenda-condivisa` il file è `content/blog/00039-agenda-condivisa.php`.
4. Copia copertina e allegati in `public/assets/blog/00039/`. Nel corpo usa `<?= $asset('nome-file.webp') ?>`.
   Il sito genera H1, indice e pulsanti di copia. Per conservare un'ancora assegna un `id` stabile al titolo.
5. Se opportuno aggiungi `service` con `applicazioni-web-su-misura`, `realizzazione-siti-web`
   o `integrazione-intelligenza-artificiale`. Un solo `'related' => ['/blog/altro-slug/']` collega le due
   pagine in entrambe le direzioni. Usa solo indirizzi esistenti. `BLOG_PER_PAGE` regola gli elenchi.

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

Incolla il prompt nella conversazione in cui hai svolto il lavoro. Per una guida tecnica sostituisci
`article` con `technical` nella voce PHP prima di inviarlo.

```text
Ora scrivi un articolo per il mio sito su [argomento]. Usa il lavoro fatto in questa conversazione.
Scrivi in italiano semplice, senza frasi fatte, ripetizioni, dati privati o esperienze inventate.
Per article rivolgiti a professionisti e piccole imprese. Per technical spiega prerequisiti, passaggi,
codice completo dei file pertinenti e verifiche. Aggiungi un punto di vista personale solo se utile.

Restituisci tre blocchi separati.
1. Una voce per content/blog/_catalog.php. Sostituisci slug, titolo, descrizione e alt.
   Lascia ID e data come segnaposto. Usa PHP valido, proteggi gli apostrofi.
   'slug-breve' => [
       'id' => 'ID', 'category' => 'article', 'date' => 'YYYY-MM-DD', 'public_visible' => false,
       'title' => '...', 'description' => '...',
       'featuredImage' => ['file' => 'copertina.webp', 'alt' => '...'],
   ],
2. Prompt in inglese per una copertina vettoriale minimale senza testo né indicazioni di formato.
3. Corpo HTML libero per il file PHP, senza H1, indice, CSS o JavaScript. Usa h2, h3, p, liste o tabelle
   quando servono. Per immagini e allegati disponibili usa <?= $asset('nome-file.ext') ?> in src o href.
   Per il codice usa <pre><code> o <pre data-code-preview><code> con &, < e > codificati come entità HTML.

Massimo 120 caratteri per riga, rientri inclusi. Vai a capo tra parole o attributi.
In PHP concatena le stringhe lunghe con il punto. Solo il codice mostrato negli esempi è escluso dal limite.
```

### Prompt per scrivere un progetto con un LLM

Copia il testo nella chat in cui il modello ha realizzato il sito o l'applicazione.

```text
Ora scrivi per il mio sito un articolo sul progetto che hai appena realizzato in questa conversazione.
Spiega perché è nato e come si usa con un esempio concreto. Scegli liberamente la struttura.
Scrivi in prima persona, in italiano semplice per chi non programma. Evita frasi fatte e ripetizioni.
Descrivi solo funzioni realizzate, indica se è una demo e ometti dati privati e credenziali.
Inserisci nel testo solo link pubblici noti. Il sito aggiunge già l'invito al contatto.

Restituisci tre blocchi separati.
1. Una voce per content/blog/_catalog.php. Sostituisci slug, titolo, descrizione e alt.
   Lascia ID e data come segnaposto. Usa PHP valido, proteggi gli apostrofi.
   'slug-breve' => [
       'id' => 'ID', 'category' => 'project', 'date' => 'YYYY-MM-DD', 'public_visible' => false,
       'title' => '...', 'description' => '...',
       'featuredImage' => ['file' => 'copertina.webp', 'alt' => '...'],
   ],
2. Prompt in inglese per una copertina vettoriale minimale senza testo né indicazioni di formato.
3. Corpo HTML libero per il file PHP, senza H1, indice, CSS o JavaScript. Usa h2, h3, p, liste o tabelle
   quando servono. Per immagini e allegati disponibili usa <?= $asset('nome-file.ext') ?> in src o href.
   Per il codice usa <pre><code> o <pre data-code-preview><code> con &, < e > codificati come entità HTML.

Massimo 120 caratteri per riga, rientri inclusi. Vai a capo tra parole o attributi.
In PHP concatena le stringhe lunghe con il punto. Solo il codice mostrato negli esempi è escluso dal limite.
```

### Come inserire e verificare il risultato

1. Sostituisci i segnaposto della voce PHP e salva il corpo HTML nel file indicato sopra.
   Se aggiorni una pagina mantieni lo slug, gli altri metadati e la visibilità esistente.
2. Genera la copertina in 16:9 e salvala come `copertina.webp`. Anche le bozze richiedono i file dichiarati.
3. Verifica catalogo e corpo con `scripts\php.bat -l percorso-del-file.php`.
   Apri [l'anteprima locale](http://devblog_public.local:8002/) e controlla elenchi, indice, immagini,
   link, download ed eventuali esempi di codice.
4. Per includere il contenuto in `dist/` imposta `'public_visible' => true` ed esegui `scripts\build.bat`.
   La build non pubblica il sito.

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
