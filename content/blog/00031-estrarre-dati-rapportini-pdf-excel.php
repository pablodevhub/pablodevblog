<p>Nel rapportino di Luca compaiono due quantità di cavo di rete. Ha usato 8 metri per il lavoro di oggi
e il cliente gli ha chiesto un preventivo per altri 12. Se nel riepilogo Excel finiscono tutti e 20,
l’ufficio registra come consumato anche il cavo rimasto in magazzino.</p>

<p>Ho preparato tre rapportini PDF per provare a estrarre ore e materiali con ChatGPT.
Puoi confrontare il risultato con un file Excel che ho compilato a parte.
Per uno dei tre interventi ho lasciato vuota la cella delle ore.</p>

<h2>Scarica i tre rapportini di intervento</h2>

<p>I nomi e i dati sono fittizi. Ogni PDF ha una sola pagina con testo selezionabile.
Il primo riporta gli orari in una scheda, il secondo è scritto come una breve relazione,
il terzo riguarda una squadra di due persone.</p>

<ul>
    <li><a href="<?= $asset('rapportino-101.pdf') ?>" download>
        <span class="icon icon-download" aria-hidden="true"></span> R-101 · Sostituzione dei filtri (PDF)</a></li>
    <li><a href="<?= $asset('rapportino-102.pdf') ?>" download>
        <span class="icon icon-download" aria-hidden="true"></span> R-102 · Collegamento di rete (PDF)</a></li>
    <li><a href="<?= $asset('rapportino-103.pdf') ?>" download>
        <span class="icon icon-download" aria-hidden="true"></span> R-103 · Montaggio delle mensole (PDF)</a></li>
</ul>

<h2>Il prompt per estrarre ore e materiali in Excel</h2>

<p>Allega i tre PDF alla stessa conversazione in ChatGPT e incolla il testo qui sotto.
Per questa prova usa solo i file di esempio. Tieni da parte il mio Excel per il confronto finale.</p>

<pre class="article-prompt"><code>Leggi i tre rapportini PDF allegati e prepara un file Excel con due fogli.

Nel foglio Interventi crea una riga per rapportino con queste colonne:
Rapporto, Data, Cliente, Tecnici, Attività, Ore, Esito.

Usa il codice del rapportino come riferimento. Scrivi le ore di lavoro
complessive come numeri decimali. Se hai inizio, fine e pausa, calcola
la durata. Se il tempo indicato per una squadra è ambiguo, lascia vuota
la cella Ore e scrivi “Da verificare” in Esito. Spiega in una nota
quale domanda rivolgere ai tecnici. Per i dati chiari scrivi “Verificato”.
Somma solo le ore verificate e indica se il totale è parziale.

Nel foglio Materiali crea una riga per ogni materiale usato con le colonne:
Rapporto, Materiale, Quantità, Unità.
Escludi i materiali solo proposti o da preventivare. Riporta una sola
volta le quantità usate dalla squadra. Non sommare unità diverse.

Se non puoi creare un file Excel, restituisci le due tabelle separate
con una tabulazione tra le colonne, da incollare in Excel.</code></pre>

<p>Se ottieni le due tabelle in formato testo, apri una cartella di lavoro vuota e incolla ciascuna
tabella nella cella A1 di un foglio diverso. Controlla che Excel riconosca le ore come numeri prima di sommarle.</p>

<h2>Perché tenere separate le ore e i materiali</h2>

<p>Nel primo intervento Anna usa due filtri e un metro e mezzo di guarnizione. Se scrivo una riga per
ogni materiale e ripeto su entrambe le righe le sue due ore e mezza, a fine mese Excel mi conta cinque ore.</p>

<p>Per questo registrerei la durata una volta sola nel foglio Interventi. Nel foglio Materiali posso aggiungere
tutte le righe che servono. Il codice R-101 mi permette di risalire al lavoro di Anna.</p>

<h2>Confronta il risultato con il file Excel di esempio</h2>

<p><a href="<?= $asset('riscontro-rapportini.xlsx') ?>" download>
    <span class="icon icon-download" aria-hidden="true"></span> Scarica il risultato atteso con le note di controllo (Excel)</a></p>

<table>
    <caption>Ore di lavoro ricavabili dai tre PDF</caption>
    <thead>
        <tr><th scope="col">Rapporto</th><th scope="col">Dato originale</th><th scope="col">Ore in Excel</th></tr>
    </thead>
    <tbody>
        <tr><th scope="row">R-101</th><td>Dalle 8:30 alle 11:00 senza pausa</td><td>2,5</td></tr>
        <tr><th scope="row">R-102</th><td>1 ora e 45 minuti</td><td>1,75</td></tr>
        <tr><th scope="row">R-103</th><td>Anna e Luca, 3 ore</td><td>Cella vuota</td></tr>
    </tbody>
</table>

<p>Il totale parziale è di <strong>4,25 ore, cioè 4 ore e 15 minuti</strong>.
Nel foglio Materiali dovresti trovare cinque righe. Alla voce Cavo di rete controlla che figurino
solo gli otto metri utilizzati da Luca.</p>

<p>Per chiudere il terzo rapportino chiederei ad Anna e Luca se hanno lavorato tre ore a testa
oppure tre ore in tutto. Nel primo caso il totale dei tre interventi sale a 10,25 ore, nel secondo a 7,25.
Scrivere zero nella cella vuota farebbe sembrare concluso un controllo ancora da fare.</p>

<h2>Quando conviene cambiare il modulo di partenza</h2>

<p>Se ricevi rapportini da fornitori diversi, puoi usare l’AI per riportarli nello stesso formato
e poi controllare i dati sui PDF originali. Se invece decidi tu come i tecnici compilano la scheda,
nel terzo rapporto aggiungerei una riga per ciascun tecnico con le sue ore.</p>

<p>Con un modulo che salva già questi dati in colonne separate, puoi esportarli direttamente in Excel.
Il PDF può rimanere la copia da consegnare al cliente.</p>

<p>Se vuoi valutare come automatizzare questo passaggio nel tuo ufficio, scrivimi quali dati ricopi
dai rapportini e in quale programma devono finire. Basta descrivere le colonne, senza inviare documenti dei clienti.</p>
