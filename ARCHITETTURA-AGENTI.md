# Manutenzione del Devblog

Usare il Prompt dei comandi di Windows e la sintassi CMD/BAT per i comandi e gli script del progetto.

## Componenti

- `app/bootstrap.php` carica e valida il `.env`. Aggiornare anche `.env.example` se cambiano le chiavi. Il progetto usa PHP 8.4+ con DOM, mbstring e XMLWriter, senza Composer.
- `app/site.php` definisce le route e il rendering comune. I link creati da `$link()` dipendono dalla profondità della route per funzionare anche sotto il percorso di un repository GitHub Pages.
- Testi della Home, email e destinazioni social sono configurabili nel `.env`. Le card di `/progetti/` sono in `app/projects.php`, con immagini in `public/assets/`.
- `app/blog.php` contiene catalogo, ordinamento, paginazione ed elaborazione dei frammenti HTML. I frammenti PHP in `content/articoli/` sono sorgenti fidati. Il parser assegna le ancore, genera l'indice e avvolge le tabelle per lo scorrimento.
- `app/seo.php` contiene i metadati per vista e per slug. Gli articoli senza override usano titolo e descrizione del catalogo. I canonical e i tag Open Graph richiedono `SITE_URL`. La build genera `robots.txt` e, con `SITE_URL`, `sitemap.xml` dalle stesse route pubblicate.
- Ogni voce del catalogo ha un `id` univoco a cinque cifre. `featuredImage.file` contiene il solo nome della copertina. `blogArticles()` lo risolve in `<id>/<file>` per il Blog, l’articolo e Open Graph. Senza copertina specifica usa `cover-default.webp` dalla radice degli asset.
- `app/views/layout.php` contiene header, menu, footer e metadati. I template delle singole pagine vanno in `app/views/`. Gli asset comuni sono in `public/assets/`, quelli di ogni articolo in `public/assets/<id>/`. Il corpo HTML degli articoli usa link relativi del tipo `../../assets/<id>/file.webp`. Il JavaScript aggiunge i controlli di copia ai blocchi `pre > code`.
- `articleMarkup()` rileva immagini collegate in `.article-image` e `.article-gallery`. Solo gli articoli che le usano caricano `article-images.js` e la modale condivisa `app/views/image-viewer.php`. Formule e sezioni espandibili usano MathML e `details/summary` nativi. Il markup di esempio è in `content/articoli/layout-php-riutilizzabile.php`.
- `public/index.php` serve l'anteprima. Poiché WAMP usa la cartella del progetto come document root, `.htaccess` consente solo le route del sito e gli asset. `scripts/build.php` esclude gli articoli con `public_visible` a `false` prima di calcolare le pagine del blog e la sitemap. Esclude anche le relative cartelle numerate da `dist/assets/`.

## Estendere

- Per una nuova pagina, aggiungere template e route a `sitePages()`, aprire la route nella regola pubblica di `.htaccess` e aggiornare il menu se serve. Conservare lo slash finale nelle route, salvo file.
- Apache, il server PHP locale e la build ammettono gli asset consentiti nella radice di `assets/`, nelle cartelle numerate e in `assets/icons/`. Aggiornare insieme i tre filtri per introdurre altri tipi o percorsi.
- `public/assets/icons/` raccoglie gli SVG di Bootstrap Icons v1.13.1, `icons.css` e la licenza MIT. Aggiungere una classe `.icon-NOME` in `icons.css` con l’URL relativo del file e riusarla con `<span class="icon icon-NOME" aria-hidden="true"></span>`.
- Tenere le modifiche a sorgenti e asset. La build rigenera `dist/` solo dopo il completamento dell'esportazione. Il file `.nojekyll` identifica la directory generata e salta Jekyll.

## Verificare

- Eseguire `php -l` sui file modificati. Su WAMP lo script `build.bat` esegue la build con il PHP attivo.
- Verificare Home, Blog, articolo, ancore e risorse su Apache e in `dist/`. Per le modifiche alla paginazione provare anche una pagina interna con più di cinque pagine nel catalogo.
- Controllare che `/.env`, `/app/bootstrap.php` e `/content/articoli/layout-php-riutilizzabile.php` siano inaccessibili da Apache. Verificare la copia del codice su HTTPS e sull'anteprima HTTP se si modifica lo script.
- Per le pratiche frontend consultare [Modern Web Guidance](https://developer.chrome.com/docs/modern-web-guidance).
