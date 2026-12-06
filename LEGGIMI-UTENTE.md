# Gestire il sito

## Anteprima e build

L'anteprima WAMP è su [devblog_public.local:8002](http://devblog_public.local:8002/). Nel `.env` imposta `CONTACT_EMAIL` per attivare «Scrivimi». Usa `SITE_URL` solo se vuoi generare i canonical con l'URL pubblico, ad esempio `https://utente.github.io/repo`. Cambiando provider, aggiorna questo valore prima della build. I link interni sono relativi.

Dal Prompt dei comandi:

```bat
cd /d "D:\SVL\web_site\php_devblog_public"
build.bat
```

`build.bat` usa il PHP attivo in WAMP portable. Una build riuscita sostituisce `dist/` e rimuove le pagine generate in precedenza. Pubblica solo `dist/`. L'indirizzo inserito in `CONTACT_EMAIL` sarà visibile nell'HTML pubblico.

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

Con il repository GitHub configurato come remoto `origin` e le credenziali Git attive, esegui dopo la build:

```bat
deploy-github.bat
```

Al primo deploy, seleziona **Settings → Pages → Deploy from a branch → gh-pages → /(root)**. Lo script usa Node.js e sincronizza il branch `gh-pages` con `dist/`, incluso `.nojekyll` per disattivare Jekyll. Tieni i sorgenti sul branch principale. Per un dominio personalizzato nel branch, aggiungi `--cname dominio.example` al comando `npx` nello script. [Configurazione di GitHub Pages](https://docs.github.com/en/pages/getting-started-with-github-pages/configuring-a-publishing-source-for-your-github-pages-site) · [Opzioni di gh-pages](https://github.com/tschaub/gh-pages#options)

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
