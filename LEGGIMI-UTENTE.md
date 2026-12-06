# Gestire il sito

## Anteprima e build

L'anteprima WAMP è su [devblog_public.local:8002](http://devblog_public.local:8002/). Nel `.env` imposta `CONTACT_EMAIL` per attivare «Scrivimi». I link interni sono relativi.

Dal Prompt dei comandi:

```bat
cd /d "D:\SVL\web_site\php_devblog_public"
build.bat
```

`build.bat` usa il PHP attivo in WAMP portable. Una build riuscita sostituisce `dist/` e rimuove le pagine generate in precedenza. Pubblica solo `dist/`. L'indirizzo inserito in `CONTACT_EMAIL` sarà visibile nell'HTML pubblico.

## SEO e sitemap

Prima di pubblicare, imposta `SITE_URL` nel `.env` con l'indirizzo pubblico completo, ad esempio `https://blog.esempio.it` oppure `https://utente.github.io/repo`. La build usa quel valore per i canonical, le anteprime social e gli URL assoluti di `dist/sitemap.xml`. Genera sempre `dist/robots.txt` e aggiunge il link alla sitemap quando `SITE_URL` è configurato.

Su un dominio dedicato, `robots.txt` è raggiungibile alla radice del dominio. Su GitHub Pages sotto `/repo/`, il file pubblicato nella sottocartella non controlla il crawling dell'host. In quel caso invia la sitemap direttamente in Search Console. [Documentazione Google](https://developers.google.com/search/docs/crawling-indexing/sitemaps/build-sitemap)

Per modificare il titolo SEO o la descrizione di una pagina o di un articolo, usa `app/seo.php`. Per gli articoli nuovi, il catalogo in `app/blog.php` fornisce titolo e descrizione di base.

## Aggiungere un articolo

1. Crea `content/articoli/nuovo-articolo.php` in UTF-8. Usa un frammento HTML con sezioni `<h2>` e sottosezioni `<h3>`. Il template stampa l'`h1`. Per il codice usa `<pre><code>…</code></pre>` ed esegui l'escape di `&`, `<` e `>`.
2. Aggiungi la chiave `nuovo-articolo` al catalogo in `app/blog.php`, con `title`, `description` e `date` nel formato `YYYY-MM-DD`. La data ordina il blog dal più recente. Mantieni lo slug per conservare l'URL pubblico.
3. Controlla `/blog/nuovo-articolo/` e rigenera `dist/`. Assegna un `id` esplicito a un titolo se vuoi conservarne il link anche quando cambi il testo. `BLOG_TOC_INCLUDE_H3=true` include gli `h3` nell'indice. `BLOG_PER_PAGE` controlla la paginazione.

Per risorse usate negli articoli, metti i file in `public/assets/` e usa percorsi come `../../assets/schema.webp`. Per cambiare la foto della Home, aggiorna `public/assets/profilo.webp` e, se cambiano le dimensioni, gli attributi dell'immagine in `app/views/home.php`.

Per una copertina, salva un'immagine preferibilmente 16:9 in `public/assets/` e aggiungi al record del catalogo:

```php
'featuredImage' => ['file' => 'copertina.webp', 'alt' => 'Descrizione della copertina'],
```

Il blog e l'articolo mostrano la copertina in un riquadro 16:9. Se ometti la chiave, viene usata `public/assets/cover-default.webp`. Usa `'alt' => ''` per un'immagine puramente decorativa.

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
