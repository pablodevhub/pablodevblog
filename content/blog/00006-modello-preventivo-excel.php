<p>Nel preventivo per tre scaffali da archivio ho inserito 45 euro per il trasporto. Nelle condizioni ho
specificato anche quante consegne comprende quel prezzo. Se il cliente mi chiede di portare due scaffali
oggi e il terzo fra un mese, sappiamo entrambi che il secondo viaggio è da concordare.</p>

<p>Ho preparato un modello Excel con due fogli. In <strong>Calcolo</strong> trovi i costi che sostieni e
i prezzi che proponi. In <strong>Preventivo</strong> trovi l’offerta da stampare per il cliente.</p>

<p><a href="<?= $asset('preventivo.xlsx') ?>" download>
    <span class="icon icon-download" aria-hidden="true"></span> Scarica il modello gratuito di preventivo Excel</a></p>

<h2>Come calcolare materiali, ore di lavoro e trasporto</h2>

<p>Nel file trovi un esempio con nomi e importi fittizi. Il cliente chiede la fornitura e il montaggio di
tre scaffali. Nel foglio Calcolo sostituisci i dati nelle celle azzurre, dalle righe 7 a 16.
Inserisci il costo e il prezzo di vendita di una singola unità. Excel li moltiplica per la quantità.</p>

<table>
    <caption>Calcolo interno per la fornitura di tre scaffali</caption>
    <thead>
        <tr><th scope="col">Voce</th><th scope="col">Quantità</th><th scope="col">Costo unitario</th>
            <th scope="col">Prezzo unitario</th><th scope="col">Importo per il cliente</th></tr>
    </thead>
    <tbody>
        <tr><th scope="row">Scaffali</th><td>3 pezzi</td><td>80 €</td><td>120 €</td><td>360 €</td></tr>
        <tr><th scope="row">Fissaggi</th><td>3 kit</td><td>6 €</td><td>10 €</td><td>30 €</td></tr>
        <tr><th scope="row">Montaggio</th><td>6 ore</td><td>22 €</td><td>40 €</td><td>240 €</td></tr>
        <tr><th scope="row">Trasporto</th><td>1 viaggio</td><td>25 €</td><td>45 €</td><td>45 €</td></tr>
    </tbody>
    <tfoot>
        <tr><th scope="row" colspan="4">Totale prima delle imposte</th><td>675 €</td></tr>
    </tfoot>
</table>

<p>Per il montaggio ho previsto due persone al lavoro per tre ore ciascuna. In totale sono sei ore.
A lavoro finito puoi confrontare la stima con le ore registrate nel rapportino di intervento che trovi
tra gli approfondimenti.</p>

<p>Alla riga 18 leggi <strong>415 € di costi e 675 € di vendita</strong>. Nel calcolo mancano eventuali
spese generali, come l’affitto del laboratorio. Per questo eviterei di chiamare guadagno la differenza
fra i due importi.</p>

<h2>Come preparare l’offerta per il cliente</h2>

<p>Apri il foglio Preventivo. Le descrizioni, le quantità e i prezzi arrivano dal primo foglio.
Compila le celle azzurre con i tuoi dati, quelli del cliente, il numero del preventivo, la data e
l’oggetto del lavoro.</p>

<p>In fondo alla pagina indica i tempi di esecuzione, fino a quando vale l’offerta e come avverrà il pagamento.
Nell’esempio ho lasciato fuori lo smontaggio e il ritiro dei vecchi scaffali. È una delle prime cose che
chiarirei con il cliente, perché quando arrivano quelli nuovi deve esserci spazio per montarli.</p>

<p>Il modello riporta gli importi prima delle imposte e non calcola l’IVA. Controlla che la dicitura in fondo
al foglio sia adatta all’offerta che vuoi presentare.</p>

<h2>Due prove prima di inviare il preventivo</h2>

<ol>
    <li>Nel foglio Calcolo cambia il costo di uno scaffale in <strong>E7</strong> da 80 a 90 euro.
        Il costo complessivo sale a 445 euro. Il prezzo per il cliente resta di 675 euro.</li>
    <li>Cambia il prezzo di vendita dello scaffale in <strong>F7</strong> da 120 a 130 euro.
        L’offerta passa a 705 euro. Il trasporto resta di 45 euro.</li>
</ol>

<p>Se compare <em>Verifica dati</em> al posto del totale, torna alla colonna I di Calcolo.
Completa le righe segnalate oppure cancella i valori dalle colonne B a F delle righe inutilizzate.
Per una voce che vuoi offrire gratuitamente, inserisci zero come prezzo di vendita.</p>

<p><strong>Esporta in PDF solo il foglio Preventivo.</strong> Apri il PDF e verifica che ci sia una sola
pagina con il nome del cliente, le voci e le condizioni. Se invii il file Excel, consegni anche il foglio
con i tuoi costi di acquisto.</p>

<h2>Quando conviene collegare il listino</h2>

<p>Se per ogni offerta cerchi gli stessi codici nei listini dei fornitori, puoi recuperare il costo aggiornato
quando selezioni l’articolo. Terrei però una copia dei prezzi usati per ogni preventivo inviato.
Se il listino cambia domani, voglio poter ricostruire l’offerta che il cliente ha ricevuto ieri.</p>

<p>Se vuoi automatizzare questo passaggio con un’applicazione web su misura, scrivimi in che formato ricevi
i listini e come stabilisci il prezzo da proporre al cliente.</p>
