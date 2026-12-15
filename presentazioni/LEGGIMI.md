# Regia — Presentazioni per registrazioni a schermo

Apri **index.html** con un doppio clic in Edge o Chrome. Funziona offline. Tieni insieme index.html, regia.js, slide.js e stile.css. Conserva le presentazioni in json/ e le immagini in images/.

## Registrazione

1. Apri un JSON o incollalo. Puoi trascinare insieme un JSON e le immagini nella pagina.
2. Clicca **Presenta**. Se necessario consenti l'apertura della seconda finestra.
3. Sposta la finestra **Slide** sul monitor destinato a OBS e fai doppio clic al centro. La presentazione mantiene il rapporto 16:9. Su monitor diversi possono comparire bande nere.
4. Cattura solo quella finestra o quel monitor con OBS. Sul secondo schermo tieni aperta Regia. Controlla l'anteprima di OBS prima di registrare.
5. Con Home torni all'inizio. Avvia la registrazione in OBS. Il timer in Regia è indipendente e non controlla OBS.

**Espandi** mostra solo la slide a schermo intero sullo stesso monitor. Per leggere il copione durante la registrazione usa invece **Presenta**. Mantieni aperta Regia fino al termine.

| Comando | Funzione |
|---|---|
| Spazio, freccia destra, Pagina giù | Passo successivo |
| Freccia sinistra, Pagina su | Passo precedente |
| Maiusc + freccia sinistra o destra | Prima visualizzazione della slide precedente o successiva |
| Home / Fine | Primo / ultimo passo |
| B | Oscura o ripristina le slide, mantenendo visibili le note in regia |
| F o doppio clic sulla slide | Attiva o disattiva lo schermo intero nella finestra attiva |
| Esc | Esci dallo schermo intero |
| T | Avvia o sospendi il timer |

Le scorciatoie funzionano quando una delle due finestre ha il focus. Puoi anche selezionare una slide nella sequenza. A− e A+ regolano il copione, che puoi scorrere con la rotellina.

## File e modifiche

In **Modifica JSON**, usa **Scarica JSON** per conservare una copia e **Carica in regia** per applicare le modifiche e ripartire dall'inizio. Il file originale resta invariato. Le modifiche in memoria si perdono alla chiusura. Le immagini restano separate dal JSON.

## Caricamento automatico delle immagini

Metti le immagini nella cartella **presentazioni/images/**, accanto a index.html. Nel campo `file` scrivi solo il nome con estensione, ad esempio `"file": "03-esempio.png"`. Il JSON può trovarsi ovunque o essere incollato direttamente. Se aggiungi un file dopo aver aperto il JSON, riapri il JSON per ripetere la ricerca.

Il pulsante **Immagini** e il trascinamento consentono di scegliere file da altre cartelle. A parità di nome, il file scelto manualmente ha la precedenza fino al ricaricamento della pagina.

## Formato JSON

Oggetto principale con **titolo** e **slide** (elenco non vuoto). Ogni slide richiede **tipo** e **titolo**. Campi facoltativi comuni:

- **etichetta** sostituisce il titolo della presentazione in alto a sinistra.
- **testo** aggiunge un breve sottotitolo.
- **parlato** contiene il copione riservato al relatore. Usa una stringa oppure un elenco di testi, uno per ciascun passo effettivo.
- **progressivo** di default è false. Con true si parte dal primo elemento già visibile. Ogni avanzamento rivela un elemento ulteriore nei tipi supportati.

| Tipo | Campi specifici | Passi con progressivo attivo |
|---|---|---|
| apertura | Nessuno | 1 |
| punti | punti, elenco di 1–5 testi | Uno per punto |
| percorso | punti, elenco di 1–4 tappe brevi | Uno per tappa |
| confronto | sinistra e destra, ciascuna con titolo e punti (1–4 testi) | 2 |
| numero | valore, numero o testo breve | 1 |
| barre | dati, 1–5 oggetti con nome e valore numerico non negativo. unita facoltativa | Uno per barra |
| immagine | file, nome esatto con estensione PNG, JPEG, WebP, GIF o AVIF | 1 |
| chiusura | Nessuno | 1 |

Usa testo semplice, titoli brevi e pochi elementi. Riserva i dettagli al parlato. In assenza di progressione ogni slide ha un solo passo. I testi vengono visualizzati letteralmente. Il lettore non esegue HTML o JavaScript contenuto nel JSON.

## Prove

- **json/01-preventivi.json** include sette slide e quindici passi. Prova le frecce in entrambe le finestre. Al primo confronto deve apparire solo il riquadro di sinistra. Avanza per mostrare anche il secondo e cambiare copione.
- **json/02-con-immagine.json** carica automaticamente **images/03-esempio.png**. Apri solo il JSON e controlla la seconda slide.
- **scripts/verifica.cjs** verifica il lettore JSON con Node.js. Dalla cartella presentazioni esegui `node scripts\verifica.cjs`. Node non serve per usare il visualizzatore.
