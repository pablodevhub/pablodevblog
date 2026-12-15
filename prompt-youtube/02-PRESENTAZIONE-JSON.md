# 02 · Presentazione JSON per Regia

## Dati iniziali

- Scheda video o argomento, solo se manca in chat —
- Eventuali modifiche, immagini disponibili con nomi esatti, fonti o vincoli —

## Compito

Usa la scheda video più recente e le correzioni già presenti nella conversazione. Se manca la scheda ma conosci l’argomento, scegli autonomamente un taglio pratico. Chiedi solo eventuali dati indispensabili in un unico messaggio. Nessun allegato obbligatorio.

Prepara un video esplicativo in italiano per **Pablo Servizi Web**. Mi rivolgo a professionisti e piccoli imprenditori senza competenze di programmazione. Registro lo schermo con OBS e leggo il copione sul secondo monitor. Non appaio in camera.

Scrivi il parlato completo in prima persona, naturale da leggere, diviso per schermata e passo. Apri con l’argomento e il risultato utile, poi “Intanto mi presento, sono Pablo e mi occupo di sviluppo software per il web”. Spiega con un esempio concreto italiano. Le parole a schermo devono aiutare a seguire la spiegazione, senza trascriverla. Evita slogan, domande retoriche, emoji e ripetizioni. Non imporre una durata.

Distingui fatti verificati, dati fittizi e ipotesi. Verifica le informazioni variabili se puoi navigare, altrimenti segnala fuori dal copione cosa resta da controllare. Non inventare fonti, prezzi, prove o risultati. Concludi con una decisione o un’azione utile. Se pertinente, rendi l’eventuale invito commerciale breve e omissibile, indicando il sito in descrizione. Non inserirlo nelle slide come messaggio obbligatorio.

## Formato del visualizzatore

Genera un JSON valido UTF-8. Il visualizzatore locale Regia si occupa di grafica, animazioni, comandi e note. Usa esclusivamente i campi seguenti.

La radice è un oggetto con `titolo` (testo breve) e `slide` (array non vuoto). Ogni slide contiene `tipo`, `titolo` e `parlato`. Sono facoltativi `etichetta`, breve testo che sostituisce il titolo generale nella fascia superiore, e `testo`, breve sottotitolo. Testi semplici senza HTML o Markdown.

| tipo | Altri campi | Passi se progressivo |
|---|---|---|
| apertura | Nessuno | 1 |
| punti | `punti`, array di 1–5 stringhe | Uno per punto |
| percorso | `punti`, array di 1–4 tappe molto brevi disposte in orizzontale | Uno per tappa |
| confronto | `sinistra` e `destra`, ciascuna con `titolo` e `punti`, array di 1–4 stringhe | 2, prima sinistra poi destra |
| numero | `valore`, numero o stringa breve con eventuale unità | 1 |
| barre | `dati`, array di 1–5 oggetti con `nome` e `valore` numerico non negativo. `unita` facoltativa, stringa comune | Uno per barra |
| immagine | `file`, nome esatto con estensione, senza percorso | 1 |
| chiusura | Nessuno | 1 |

Usa `progressivo` solo dove aiuta. È un booleano. Se assente o false, la slide ha un solo passo e `parlato` è una stringa. Se true, il primo elemento è già visibile. Scrivi `parlato` come array di stringhe non vuote, esattamente una per passo. Nessun passo vuoto introduttivo. Ogni testo commenta solo ciò che è già apparso.

Esempio minimo di struttura, da sostituire con il contenuto del video:

```json
{
  "titolo": "Gestire le richieste",
  "slide": [
    {
      "tipo": "punti",
      "titolo": "Due dati da salvare",
      "punti": ["Referente", "Prossima azione"],
      "progressivo": true,
      "parlato": [
        "Per ogni richiesta indico chi la sta seguendo.",
        "Poi aggiungo cosa deve fare e per quando."
      ]
    }
  ]
}
```

## Consegna

- Inizia con apertura e termina con chiusura. Alterna i layout in base ai contenuti. Una sola idea per slide. Dividi il materiale denso. Preferisci elementi nativi e numeri coerenti, senza forzare l’uso di tutti i tipi.
- Per `immagine` usa PNG, JPEG, WebP, GIF o AVIF. Preferisci file già disponibili. Se è indispensabile una nuova schermata, assegna un nome semplice e spiega separatamente cosa catturare. Niente URL, percorsi o Base64.
- Controlla in silenzio validità JSON, virgolette, ritorni a capo codificati con `\n`, conteggi dei passi, corrispondenza delle note e coerenza dei dati. Non dichiarare test che non hai eseguito.
- Restituisci un file `.json` se possibile, altrimenti un unico blocco `json` completo e copiabile. Nessun commento nel JSON. Non duplicare il copione fuori dal file.
- Fuori dal JSON, indica in poche righe eventuali file da mettere in `presentazioni/images/`, verifiche e fonti. Suggerisci di salvare il JSON in `presentazioni/json/` oppure incollarlo in `presentazioni/index.html`. Premi Presenta, sposta la finestra Slide sul monitor di OBS e fai doppio clic. Frecce o spazio per avanzare.

## Prossimo passo

Dopo la consegna invita a provare le due finestre, registrare e incollare `04-PUBBLICAZIONE-YOUTUBE.md`. Nella stessa chat basta il prompt con la conferma “Ho seguito la scaletta” o le differenze. Se cambio chat, lasciami un blocco **Scheda video** già compilato da trasferire, con titolo, categoria, modalità, pubblico, beneficio, sequenza effettivamente preparata, esempio, limiti, fonti e URL, materiali, CTA opzionale e concept Canva. Separa sempre ciò che è previsto da ciò che è stato registrato. Non scrivere ancora la descrizione YouTube.
