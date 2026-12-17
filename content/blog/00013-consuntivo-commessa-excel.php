<p>Il montaggio è durato un'ora più del previsto. Quanto è costata quell'ora? Sul posto c'erano due persone,
ciascuna con un costo di 22 € all'ora. Alla fine del lavoro, la spesa in più è di 44 €.</p>

<p>Ho ripreso i tre scaffali della guida sul preventivo per mostrare come fare il consuntivo di una commessa
in Excel. Nell'esempio, con dati fittizi, avevamo stimato 415 € di costi. A lavoro finito ne contiamo 465.
Per capire da dove arrivano i 50 € di differenza bastano il preventivo interno, i rapportini e l'elenco
dei materiali usati.</p>

<p><a href="<?= $asset('consuntivo-commessa.xlsx') ?>" download>
    <span class="icon icon-download" aria-hidden="true"></span>
    Scarica il modello Excel per il consuntivo di commessa</a></p>

<h2>Quali cifre prendere dal preventivo</h2>

<p>Per il montaggio abbiamo indicato al cliente 40 € all'ora. Nel calcolo interno abbiamo previsto un costo
di 22 € per ogni ora di lavoro. Per confrontare la stima con la spesa effettiva usiamo i <strong>22 €</strong>.
I 40 € servono a calcolare il prezzo dell'offerta.</p>

<p>Conserva una copia dei calcoli che hai fatto quando hai preparato l'offerta. Se nel frattempo il fornitore
ha cambiato il prezzo degli scaffali, ti servirà ancora il vecchio prezzo per capire quanto ha inciso l'aumento.</p>

<h2>Come ricostruire le ore e i materiali a fine lavoro</h2>

<p>Nel preventivo avevamo calcolato tre ore a testa. Dai rapportini risulta che le due persone hanno lavorato
quattro ore ciascuna. Prima di iniziare il montaggio hanno dovuto liberare la parete dell'archivio.
Per i fissaggi hanno usato un kit in più, costato 6 €.</p>

<table>
    <caption>Commessa 014/2027 · Fornitura e montaggio di tre scaffali</caption>
    <thead>
        <tr><th scope="col">Voce</th><th scope="col">Stima</th><th scope="col">Consuntivo</th>
            <th scope="col">Differenza</th></tr>
    </thead>
    <tbody>
        <tr><th scope="row">Scaffali</th><td>3 × 80 €</td><td>3 × 80 €</td><td>0 €</td></tr>
        <tr><th scope="row">Fissaggi</th><td>3 × 6 €</td><td>4 × 6 €</td><td>+6 €</td></tr>
        <tr><th scope="row">Montaggio</th><td>6 × 22 €</td><td>8 × 22 €</td><td>+44 €</td></tr>
        <tr><th scope="row">Trasporto</th><td>1 × 25 €</td><td>1 × 25 €</td><td>0 €</td></tr>
    </tbody>
    <tfoot>
        <tr><th scope="row">Totale</th><td>415 €</td><td>465 €</td><td>+50 €</td></tr>
    </tfoot>
</table>

<p>Per i materiali conta anche ciò che rientra in magazzino. Se hai portato cinque kit dal cliente
e ne riporti indietro uno ancora sigillato, alla commessa ne assegni quattro.</p>

<h2>Come compilare il file Excel</h2>

<ol>
    <li>Salva una copia per ogni lavoro. Nella cella D2 scrivi lo stesso numero di commessa che usi sui rapportini.</li>
    <li>Nelle righe da 7 a 16 sostituisci le voci di esempio. Indica l'unità di misura e inserisci nelle colonne
        D ed E la quantità prevista e il costo di una singola unità.</li>
    <li>In F e G riporta la quantità effettiva e il costo unitario reale. Per una spesa imprevista inserisci
        zero in D ed E. Lascia completamente vuote le righe che non usi.</li>
    <li>Leggi la differenza nella colonna J. Un valore positivo indica una spesa in più. Se compare
        «Completa», controlla i dati della riga. I totali tornano visibili quando tutte le voci sono complete.</li>
</ol>

<p>Per fare una prova, cambia il costo di ogni scaffale nella cella <strong>G7 da 80 a 85 €</strong>.
La quantità è rimasta la stessa, ma i tre scaffali ora costano 15 € in più. Alla riga 18 il consuntivo
sale a 480 € e la differenza a 65 €.</p>

<h2>Cosa cambiare nel prossimo preventivo</h2>

<p>Io lascerei le sei ore previste per il montaggio e aggiungerei una domanda al sopralluogo.
Chi si occupa di liberare la parete prima della consegna? Se lo fa il cliente, posso tenere la stima iniziale.
Se lo facciamo noi, aggiungo una voce per lo spostamento dei mobili.</p>

<p>Fra qualche mese, leggere «otto ore di montaggio» potrebbe farmi sopravvalutare il tempo necessario
per installare tre scaffali. Per questo in fondo al foglio ho lasciato uno spazio dove annotare il motivo
della differenza.</p>

<p>Se per chiudere ogni commessa devi ricopiare le ore da più rapportini e cercare i materiali in altri file,
scrivimi dove registri questi dati e quale riepilogo ti serve. Possiamo valutare come riunirli
in un'applicazione web.</p>
