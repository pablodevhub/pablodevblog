# Manutenzione del Devblog

Usare il Prompt dei comandi di Windows e la sintassi CMD/BAT per i comandi e gli script del progetto.

## Componenti

- Per l'attività editoriale seguire `AGENTS.md`. Il piano e lo storico in `storage/editoriale/` sono locali. `scripts/workspace.php` gestisce inventario, lock e file temporanei. Non usare l'inventario come input della build.
- `strumenti` ha elenco paginato se popolato. `soluzioni` usa il prefisso URL `/servizi/` senza elenco autonomo. Entrambi richiedono `service`, hanno frammenti HTML/PHP con helper `$asset` e condividono `app/views/resource.php`. La Home usa `home_order` per progetti e strumenti e data e ID per gli articoli.

- `app/bootstrap.php` carica e valida il `.env`. Aggiornare anche `.env.example` se cambiano le chiavi. Il progetto usa PHP 8.4+ con DOM, mbstring e XMLWriter, senza Composer.
- `app/site.php` collega route, menu e rendering. `app/sections.php` definisce le sezioni, ordina le voci per data e genera gli elenchi paginati e i dettagli. `app/views/listing.php` riusa la paginazione per i diversi layout.
- I link creati da `$link()` dipendono dalla profondità della route per funzionare anche sotto il percorso di un repository GitHub Pages. Testi della Home, email e canale YouTube sono configurabili nel `.env`.
- `sectionEntries()` in `app/sections.php` carica `content/<sezione>/_catalog.php` e risolve i sorgenti come `content/<sezione>/<id>-<slug>.php`. Convalida gli ID a cinque cifre e controlla i duplicati nel singolo catalogo. `entryPath()` usa lo slug del catalogo per l’URL.
- `blogArticles()` legge solo `content/blog/_catalog.php`. ID globali crescenti per data di creazione.
  `category` è obbligatoria. `article` e `project` condividono /blog/, `technical` usa /blog-tecnico/.
  /progetti/ filtra i progetti prima della paginazione. Ogni corpo è un frammento HTML libero in PHP.
- `app/technical-projects.php` alimenta la pagina autonoma /progetti-tecnici/ con collegamenti esterni.
  Per i tre URL storici `app/site.php` genera redirect statici esclusi dalla sitemap. In anteprima PHP usa 301.
- `app/seo.php` usa i metadati per vista e quelli definiti in `seo` nel record di ogni voce. I canonical e i tag Open Graph richiedono `SITE_URL`. La build genera `robots.txt` e, con `SITE_URL`, `sitemap.xml` dalle stesse route pubblicate.
- `ASSET_ROOT` in `app/assets.php` definisce la radice comune. Articoli e progetti usano `public/assets/blog/<id>/`. Per immagini e download nei frammenti usa `<?= $asset('file.webp') ?>`. Il renderer ricava la cartella della voce e la profondità del link.
- `featuredImage.file` contiene il nome della copertina nella cartella dell’articolo. Senza una copertina specifica viene usata `cover-default.webp` dalla radice comune.
- `app/views/layout.php` contiene header e metadati. Il footer e le voci dei menu sono parziali riutilizzabili. Il JavaScript aggiunge i controlli di copia ai blocchi `pre > code`.
- `articleMarkup()` rileva immagini collegate in `.article-image` e `.article-gallery`. Solo gli articoli che le usano caricano `article-images.js` e la modale condivisa `app/views/image-viewer.php`. Formule e sezioni espandibili usano MathML e `details/summary` nativi. Il markup di esempio è in `content/blog/00015-layout-php-riutilizzabile.php`.
- `public/index.php` serve l'anteprima. Poiché WAMP usa la cartella del progetto come document root, `.htaccess` consente solo le route del sito e i file statici in `public/`. `scripts/build.php` esclude le voci con `public_visible` a `false` prima di calcolare gli elenchi e la sitemap. Esclude anche le cartelle dei relativi asset.

## Estendere

- Per una nuova pagina, aggiungere template e route a `sitePages()`, aprire la route nella regola pubblica di `.htaccess` e aggiornare il menu se serve. Conservare lo slash finale nelle route, salvo file.
- Il server PHP locale e la build condividono il filtro `isPublicAsset()`. Se si aggiunge un nuovo tipo di file, aggiornare anche il filtro in `.htaccess`.
- `public/assets/icons/` raccoglie gli SVG di Bootstrap Icons v1.13.1, `icons.css` e la licenza MIT. Aggiungere una classe `.icon-NOME` in `icons.css` con l’URL relativo del file e riusarla con `<span class="icon icon-NOME" aria-hidden="true"></span>`.
- Tenere le modifiche a sorgenti e asset. La build rigenera `dist/` solo dopo il completamento dell'esportazione. Il file `.nojekyll` identifica la directory generata e salta Jekyll.

## Verificare

- Eseguire `php -l` sui file modificati. Su WAMP lo script `scripts/build.bat` esegue la build con il PHP indicato in `gestione.ini`.
- Verificare le sezioni, una pagina di dettaglio per ciascuna e i relativi asset su Apache e in `dist/`. Per le modifiche alla paginazione provare anche una pagina interna con più di cinque pagine nel catalogo.
- Controllare che `/.env`, `/app/bootstrap.php` e `/content/blog/00015-layout-php-riutilizzabile.php` siano inaccessibili da Apache. Verificare la copia del codice su HTTPS e sull'anteprima HTTP se si modifica lo script.
- Per le pratiche frontend consultare [Modern Web Guidance](https://developer.chrome.com/docs/modern-web-guidance).
