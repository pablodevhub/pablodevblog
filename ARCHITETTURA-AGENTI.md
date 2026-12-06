# Manutenzione del Devblog

Usare il Prompt dei comandi di Windows e la sintassi CMD/BAT per i comandi e gli script del progetto.

## Componenti

- `app/bootstrap.php` carica e valida il `.env`. Aggiornare anche `.env.example` se cambiano le chiavi. Il progetto usa PHP 8.4+ con DOM, mbstring e XMLWriter, senza Composer.
- `app/site.php` definisce le route e il rendering comune. I link creati da `$link()` dipendono dalla profondità della route per funzionare anche sotto il percorso di un repository GitHub Pages.
- `app/blog.php` contiene catalogo, ordinamento, paginazione ed elaborazione dei frammenti HTML. I frammenti PHP in `content/articoli/` sono sorgenti fidati. Il parser assegna le ancore, genera l'indice e avvolge le tabelle per lo scorrimento.
- `app/seo.php` contiene i metadati per vista e per slug. Gli articoli senza override usano titolo e descrizione del catalogo. I canonical e i tag Open Graph richiedono `SITE_URL`. La build genera `robots.txt` e, con `SITE_URL`, `sitemap.xml` dalle stesse route pubblicate.
- Il campo facoltativo `featuredImage` del catalogo contiene `file` (nome dell'asset locale) e `alt`. `blogArticles()` assegna `cover-default.webp` se il campo è assente. I template Blog e articolo condividono `app/views/featured-image.php`.
- `app/views/layout.php` contiene header, menu, footer e metadati. I template delle singole pagine vanno in `app/views/`. `public/assets/` contiene risorse con nomi semplici, in un solo livello. Il JavaScript è caricato sulle pagine articolo e aggiunge i controlli di copia ai blocchi `pre > code`.
- `public/index.php` serve l'anteprima. Poiché WAMP usa la cartella del progetto come document root, `.htaccess` consente solo le route pubbliche e gli asset. `scripts/build.php` usa le stesse route e le scrive come `index.html` in `dist/`.

## Estendere

- Per una nuova pagina, aggiungere template e route a `sitePages()`, aprire la route nella regola pubblica di `.htaccess` e aggiornare il menu se serve. Conservare lo slash finale nelle route, salvo file.
- Per introdurre altri tipi o percorsi di asset, aggiornare i filtri di Apache, del server PHP locale e della build insieme.
- Tenere le modifiche a sorgenti e asset. La build rigenera `dist/` solo dopo il completamento dell'esportazione. Il file `.nojekyll` identifica la directory generata e salta Jekyll.

## Verificare

- Eseguire `php -l` sui file modificati. Su WAMP lo script `build.bat` esegue la build con il PHP attivo.
- Verificare Home, Blog, articolo, ancore e risorse su Apache e in `dist/`. Per le modifiche alla paginazione provare anche una pagina interna con più di cinque pagine nel catalogo.
- Controllare che `/.env`, `/app/bootstrap.php` e `/content/articoli/layout-php-riutilizzabile.php` siano inaccessibili da Apache. Verificare la copia del codice su HTTPS e sull'anteprima HTTP se si modifica lo script.
- Per le pratiche frontend consultare [Modern Web Guidance](https://developer.chrome.com/docs/modern-web-guidance).
