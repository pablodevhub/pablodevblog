# 03 · Presentazione HTML personalizzata

## Dati iniziali

- Scheda video o argomento, solo se manca in chat —
- Eventuali modifiche, immagini disponibili con nomi esatti, fonti o vincoli —

## Compito

Usa la scheda video più recente e le correzioni già presenti nella conversazione. Se manca la scheda ma conosci l’argomento, scegli autonomamente un taglio pratico. Chiedi solo eventuali dati indispensabili in un unico messaggio. Nessun allegato obbligatorio.

Prepara un video esplicativo in italiano per **Pablo Servizi Web**. Mi rivolgo a professionisti e piccoli imprenditori senza competenze di programmazione. Registro lo schermo con OBS e leggo il copione sul secondo monitor. Non appaio in camera.

Scrivi il parlato completo in prima persona, naturale da leggere, diviso per schermata e passo. Apri con l’argomento e il risultato utile, poi “Intanto mi presento, sono Pablo e mi occupo di sviluppo software per il web”. Spiega con un esempio concreto italiano. Le parole a schermo devono aiutare a seguire la spiegazione, senza trascriverla. Evita slogan, domande retoriche, emoji e ripetizioni. Non imporre una durata.

Distingui fatti verificati, dati fittizi e ipotesi. Verifica le informazioni variabili se puoi navigare, altrimenti segnala fuori dal copione cosa resta da controllare. Non inventare fonti, prezzi, prove o risultati. Concludi con una decisione o un’azione utile. Se pertinente, rendi l’eventuale invito commerciale breve e omissibile, indicando il sito in descrizione. Non inserirlo nelle slide come messaggio obbligatorio.

## Realizzazione

Crea una presentazione su misura per l’argomento, apribile con doppio clic in Edge o Chrome su Windows. Consegnami un unico documento HTML completo con CSS, JavaScript vanilla e SVG incorporati. Funziona offline, senza server, framework, CDN, font remoti, build o dipendenze da Regia. Usa UTF-8 e lingua italiana. Se lo sviluppo è lungo, riduci la complessità delle scene salvaguardando il copione e i controlli.

### Direzione visiva

- Composizione 16:9 scalabile, centrata, con eventuali bande nere esterne. Dimensiona testi, spazi e disegni rispetto alla superficie della slide. Verifica che tutto resti visibile, anche a 1280×720.
- Sfondo scuro. Per tutte le superfici, testi, bordi e ombre usa grigi puri con R=G=B. Scegli un solo colore primario adatto al tema e poche sue varianti per guidare l’attenzione. Mantieni i colori originali delle foto e degli screenshot.
- Aspetto minimale, tipografia di sistema, titoli leggibili, margini ampi, poche parole. Piccola etichetta e contatore discreto se utili. Evita gradienti, elementi decorativi e animazioni continue.
- Sfrutta la libertà dell’HTML per ciò che serve davvero. Ad esempio, affianca due schermate allineate, ingrandisci un dettaglio, evidenzia un campo o costruisci un diagramma passo dopo passo. Transizioni brevi e sobrie. Nessun avanzamento automatico.

### Immagini

Preferisci elementi realizzabili con HTML, CSS e SVG. Per foto e screenshot reali usa i nomi forniti e percorsi relativi `images/nome-file.ext` accanto all’HTML. Inserisci un selettore multiplo nella regia per sostituire i file per nome. Per immagini indispensabili ancora da preparare elenca nome, soggetto e ritaglio. Avvisa in regia se mancano risorse. Non inventare schermate reali, loghi o dati personali. Non richiedere allegati per iniziare.

### Due monitor

1. Il documento principale è la regia. Mostra slide corrente, copione completo del passo corrente con caratteri regolabili, anteprima del passo successivo, posizione, selettore delle slide e timer indipendente con pausa e azzeramento.
2. Un clic su **Presenta** apre una seconda finestra con la sola superficie da registrare. Nascondi note, comandi, cursore e notifiche. Gestisci popup bloccato, chiusura e riapertura sulla posizione corrente. Usa un unico stato per le due viste. Evita richieste di rete per leggere file locali.
3. Sincronizza i comandi da entrambe le finestre. Spazio e freccia destra avanzano di un passo, sinistra torna indietro, Maiusc con frecce cambia slide, Home e Fine vanno agli estremi. B oscura e ripristina senza perdere la posizione. F o doppio clic attiva lo schermo intero nella finestra attiva. Esc ne esce. Non intercettare la digitazione nei campi.
4. Mantieni scene, materiali e note facilmente modificabili. Associa il copione a ogni stato visivo, anche tornando indietro. Evita di mostrare contenuti del passo successivo in anticipo.

## Consegna

Fornisci il file HTML pronto da salvare o un solo blocco di codice completo, senza omissioni. Non ripetere il parlato fuori dal file. Aggiungi solo le istruzioni necessarie per le immagini, l’avvio e la cattura in OBS della finestra delle slide. Controlla navigazione, leggibilità, sincronizzazione, apertura offline e assenza di note nel monitor pubblico. Distingui i controlli realmente eseguiti da quelli da provare.

## Prossimo passo

Dopo la consegna invita a provare le due finestre, registrare e incollare `04-PUBBLICAZIONE-YOUTUBE.md`. Nella stessa chat basta il prompt con la conferma “Ho seguito la scaletta” o le differenze. Se cambio chat, lasciami un blocco **Scheda video** già compilato da trasferire, con titolo, categoria, modalità, pubblico, beneficio, sequenza effettivamente preparata, esempio, limiti, fonti e URL, materiali, CTA opzionale e concept Canva. Separa sempre ciò che è previsto da ciò che è stato registrato. Non scrivere ancora la descrizione YouTube.
