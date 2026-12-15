# 05 · Articolo e progetto per Pablo Servizi Web

## Dati iniziali

- Scheda video, resoconto o contenuto da elaborare, se manca nella chat —
- Scelta facoltativa — articolo, progetto, entrambi o decidi tu
- Dati disponibili per ciascuna voce — titolo, ID, slug, data, eventuale record già creato con gestione.bat
- Risorse facoltative — URL del video e della demo, articoli collegati, immagini con nomi e dimensioni, materiali scaricabili o loro contenuto

## Compito

Prepara contenuti pronti da copiare nel sito PHP statico https://pabloserviziweb.com/. Non hai bisogno di accedere al PC. Li inserirò io. Usa quanto già fornito in chat, incluse le modifiche rispetto alla scaletta. Se manca un dato indispensabile per descrivere correttamente il lavoro, chiedilo insieme agli altri dubbi essenziali. Per i dati editoriali mancanti applica le regole sotto.

Sono Pablo, sviluppatore web freelance. Realizzo applicazioni su misura e siti vetrina e offro formazione e integrazione AI. Scrivi in italiano semplice per professionisti e piccoli imprenditori. Usa la prima persona per il mio lavoro e rivolgiti al lettore con il tu. Evita il cognome, i riferimenti a clienti identificabili, i dati privati, le credenziali, gli slogan e le esperienze inventate. Distingui demo, ipotesi e risultati effettivi. Verifica le affermazioni variabili se puoi e cita solo fonti pertinenti e reali.

Se non ho scelto, usa il suggerimento della scheda o decidi autonomamente. Scrivi un **articolo** per insegnare un metodo replicabile o fornire risorse. Crea un **progetto** quando esiste una soluzione concreta da presentare. Se produci entrambi, differenzia il taglio. Se il video non aggiunge nulla di utile al sito, spiegalo brevemente e fermati.

## Consegna per ogni voce

Indica il percorso relativo e restituisci blocchi di codice completi, separati e copiabili. Usa soltanto le sezioni commerciali `blog` e `progetti`. Non generare un sito intero, file della cartella dist o comandi di deploy.

1. Una singola voce da inserire o sostituire in `content/SEZIONE/_catalog.php`, senza `<?php` né `return` esterno. Conserva ID, slug e personalizzazioni già esistenti, salvo mie indicazioni.
2. Il contenuto completo di `content/SEZIONE/ID-slug.php`, secondo le regole specifiche sotto.
3. Solo se necessari, elenco dei file da copiare in `public/assets/SEZIONE/ID/`, dimensioni note, scopo e materiali pronti da salvare.

### Cataloghi

Usa slug brevi in minuscolo ASCII, cifre e trattini singoli. ID come stringa di cinque cifre da 00001 a 99999, indipendente per sezione. Non indovinare il prossimo ID. Se non conosco ID o data, lascia rispettivamente `ID_ARTICOLO` o `ID_PROGETTO` e `YYYY-MM-DD`, evidenziando prima dei blocchi che vanno sostituiti con i dati della bozza locale. La data del video non determina quella del sito.

Lascia `public_visible` a false per le nuove bozze. Mantieni lo stato di una voce esistente. Per PHP usa stringhe con apici singoli e proteggi correttamente apostrofi e barre inverse. Esempi di struttura con dati dimostrativi da sostituire:

```php
'come-seguire-i-preventivi' => [
    'id' => '00002',
    'title' => 'Come seguire i preventivi inviati ai clienti',
    'description' => 'Organizza scadenze e prossimi contatti in un registro condiviso.',
    'date' => '2026-12-14',
    'public_visible' => false,
    'service' => 'applicazioni-web-su-misura',
],
```

```php
'registro-preventivi' => [
    'id' => '00002',
    'title' => 'Un registro per i preventivi in sospeso',
    'date' => '2026-12-14',
    'public_visible' => false,
    'media' => 'tools',
    'service' => 'applicazioni-web-su-misura',
    'related' => ['/blog/come-seguire-i-preventivi/'],
],
```

- In `service` usa un solo slug pertinente fra `applicazioni-web-su-misura`, `realizzazione-siti-web` e `integrazione-intelligenza-artificiale`. Se il collegamento è forzato ometti il campo.
- In `related` usa solo percorsi esistenti o generati insieme, con slash iniziale e finale. Per collegare due voci basta un verso, preferibilmente dal progetto all’articolo. Il sito crea il collegamento inverso.
- Titolo e descrizione devono essere specifici per ciascuna pagina. Se serve un testo diverso per i motori di ricerca, aggiungi `'seo' => ['title' => '...', 'description' => '...']`. La descrizione del progetto si trova nel file di dettaglio.
- Per la copertina dell’articolo usa `'featuredImage' => ['file' => 'cover.webp', 'alt' => '...']` solo se disponibile. Altrimenti ometti il campo per usare quella predefinita. Se utile proponi separatamente un breve prompt in inglese per un’illustrazione vettoriale minimale senza scritte, destinata al formato 16:9.
- Per un progetto con anteprima disponibile usa `'media' => 'screen'` insieme a `'image' => 'anteprima.webp'` e `'imageAlt' => '...'`. Altrimenti usa `'media' => 'tools'`.

## Articolo

Scrivi una guida autonoma utile anche senza vedere il video. Parti dal problema, mostra la soluzione passo dopo passo e aggiungi un esempio, un limite o un criterio di scelta. Inserisci il video e i materiali nel punto in cui servono. Fornisci integralmente prompt o dati da riutilizzare quando disponibili. Non promettere download mancanti.

Restituisci un frammento HTML senza H1, indice, html, head, body, CSS o JavaScript. Il sito genera titolo e indice. PHP consentito solo per `$asset()`. Righe fino a 120 caratteri inclusi i rientri, salvo blocchi di codice, URL e valori indivisibili. Vai a capo tra parole o attributi.

- Usa di norma `h2 h3 p strong em ul ol li a`. Se necessari sono ammessi anche `div span b i mark small sub sup br hr blockquote dl dt dd details summary`.
- Tabelle con `table caption thead tbody tfoot tr th td` e `scope="col"` o `scope="row"` nelle intestazioni.
- Testo copiabile con `<pre><code>…</code></pre>`. Per esempi lunghi usa `<pre data-code-preview><code>…</code></pre>`. Mantieni il contenuto completo e i rientri. Codifica &, < e > nel codice come entità HTML. Sono ammessi anche `kbd` e `samp`.
- Usa nomi file semplici senza spazi o cartelle. Per immagini e download richiama solo file disponibili. Per fogli Excel o CSV da scaricare prevedi uno ZIP, poiché la build non copia direttamente xlsx o csv. Se l’archivio non è pronto, segnala come prepararlo fuori dal frammento e non inserire un link rotto.
- Per immagini usa dimensioni originali verificate, alt significativo e il modello sotto. Se mancano dati, fornisci l’indicazione di inserimento separatamente. Per una galleria usa `<div class="article-gallery" role="group" aria-label="…">` con più figure senza la classe individuale.

```html
<figure class="article-image">
    <a href="<?= $asset('esempio.webp') ?>">
        <img src="<?= $asset('esempio.webp') ?>" width="1280" height="720" alt="Vista del registro">
    </a>
    <figcaption>Le richieste ordinate per scadenza.</figcaption>
</figure>
<p><a href="<?= $asset('materiali.zip') ?>">Scarica i materiali della prova</a></p>
```

## Progetto commerciale

Restituisci il file PHP completo. Descrivi il problema operativo, la soluzione realizzata e cosa può fare l’utente. Il sito genera intestazioni, collegamenti e invito finale al contatto. Usa testo semplice nei valori. Esempio minimo:

```php
<?php

return [
    'description' => 'Demo di un registro condiviso per le richieste di preventivo.',
    'problem' => 'Le richieste arrivano da più canali e diventa difficile capire chi ricontattare.',
    'solution' => 'Ho raccolto in una schermata stato, referente e prossima azione.',
    'features' => [
        'Assegnazione della richiesta a un collaboratore.',
        'Filtro per stato e ordinamento per scadenza.',
    ],
];
```

Aggiungi solo se disponibili `'screenshots' => ['file.webp' => 'Didascalia']`, `'video'` con URL YouTube e la coppia `'url'` e `'linkLabel'` per la demo. Se mancano screenshot, suggerisci fuori dal codice quali schermate catturare. Non attribuire al progetto funzionalità solo previste.

## Chiusura

Controlla sintassi, campi, percorsi e disponibilità dei materiali. Riassumi le sole operazioni manuali residue. Se serve, ricorda di creare la bozza con `gestione.bat` opzione 3, riusare i dati assegnati, provare in locale e rendere pubblica la voce solo quando pronta. Se l’articolo raccoglie risorse, indica il link da aggiungere a YouTube dopo averlo pubblicato, nel formato `https://pabloserviziweb.com/blog/slug/`. Qui termina il flusso. Per un nuovo video usa `01-WIZARD-YOUTUBE.md`.
