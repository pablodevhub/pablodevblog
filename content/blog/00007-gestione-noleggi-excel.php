<p>Un cliente vuole due mountain bike di misura M da lunedì 7 a domenica 13 giugno.
Lunedì ne hai cinque libere. Venerdì, però, ne resta una sola.</p>

<p>Prima di confermare la prenotazione guarderei la giornata in cui ho meno bici disponibili.
In questo caso posso offrire al cliente una bici per tutta la settimana oppure due fino a giovedì.
Per proporgli la seconda possibilità devo sapere anche <strong>quando</strong> comincia il problema.</p>

<p>Ho preparato un file Excel che mostra entrambe le informazioni. Puoi usarlo anche per altre attrezzature
che noleggi a giornata, purché i pezzi dello stesso tipo e della stessa misura siano intercambiabili.</p>

<p><a href="<?= $asset('noleggi.xlsx') ?>" download>
    <span class="icon icon-download" aria-hidden="true"></span> Scarica il modello Excel gratuito per i noleggi</a></p>

<h2>Come leggere il calendario delle disponibilità</h2>

<p>Apri il foglio <strong>Disponibilità</strong>. Trovi già inserita la richiesta di due bici dal 7 al
13 giugno 2027. I dati sono fittizi. Il codice <strong>MTB-M</strong> identifica le sei mountain bike di misura M.</p>

<table>
    <caption>Disponibilità prima di accettare la nuova richiesta</caption>
    <thead>
        <tr><th scope="col">Giorno</th><th scope="col">Bici già prenotate</th>
            <th scope="col">Bici libere</th><th scope="col">Posso noleggiarne due?</th></tr>
    </thead>
    <tbody>
        <tr><th scope="row">Lunedì 7</th><td>1</td><td>5</td><td>Sì</td></tr>
        <tr><th scope="row">Martedì 8</th><td>1</td><td>5</td><td>Sì</td></tr>
        <tr><th scope="row">Mercoledì 9</th><td>4</td><td>2</td><td>Sì</td></tr>
        <tr><th scope="row">Giovedì 10</th><td>3</td><td>3</td><td>Sì</td></tr>
        <tr><th scope="row">Venerdì 11</th><td>5</td><td>1</td><td><strong>No</strong></td></tr>
        <tr><th scope="row">Sabato 12</th><td>2</td><td>4</td><td>Sì</td></tr>
        <tr><th scope="row">Domenica 13</th><td>0</td><td>6</td><td>Sì</td></tr>
    </tbody>
</table>

<p>Venerdì si sovrappongono due prenotazioni. Il gruppo B restituisce tre bici e il gruppo C ne ritira due.
Il modello considera occupati <strong>sia il giorno del ritiro sia quello della restituzione</strong>.
Per questo sottrae cinque bici dalle sei in inventario.</p>

<p>Se il gruppo B rientra alle nove e il gruppo C arriva alle sedici, potresti avere il tempo di controllare
le bici e consegnarle di nuovo. Per gestire questi passaggi servono anche gli orari. Il file lavora a giornate intere.</p>

<h2>Come verificare una richiesta prima di confermarla</h2>

<p>Nel foglio Disponibilità cambia la data finale in <strong>D6</strong> dal 13 al 10 giugno 2027.
Ora il minimo sale a due e puoi confermare entrambe le bici. Per provare un’altra richiesta modifica
le quattro celle azzurre della riga 6.</p>

<ul>
    <li><strong>B6</strong> — scegli il codice del prodotto.</li>
    <li><strong>C6 e D6</strong> — inserisci il primo e l’ultimo giorno, fino a 31 giorni consecutivi.</li>
    <li><strong>E6</strong> — indica quanti pezzi ti ha chiesto il cliente.</li>
</ul>

<p>La prova lascia libera la merce. Quando il cliente accetta, aggiungi una riga nel foglio
<strong>Prenotazioni</strong> con il suo nome o riferimento, il codice, le date e la quantità confermata.</p>

<p>Se registri le due bici dal 7 al 10 giugno e torni al calendario, vedrai <em>Quantità insufficiente</em>.
È corretto. La richiesta è rimasta nella riga 6 e ora stai verificando se puoi accettare
<strong>altre due bici</strong> per le stesse date. Per il 9 giugno le hai già assegnate tutte.</p>

<h2>Come adattare il file ai tuoi prodotti</h2>

<p>Salva una copia. Nel foglio Prenotazioni cancella i dati di esempio da B7 a F11.
In <strong>Inventario</strong> sostituisci le tre righe di esempio con i tuoi prodotti.
Usa un codice diverso per ciascuna combinazione di tipo e misura. Se la misura non serve, scrivi
<em>Unica</em> nella relativa colonna.</p>

<p>Hai spazio per 50 codici e 200 righe di prenotazione. Se un cliente prende prodotti di due misure,
inserisci due righe. Per annullare una prenotazione cancella i valori da B a F e lascia la formula in G.</p>

<p>Se compare <em>Verifica</em>, controlla i codici, le date e le quantità nelle righe segnalate.
Se invece il calendario mostra <em>Oltre il limite</em>, per quel giorno hai già confermato più pezzi
di quanti ne risultino in inventario.</p>

<h2>Quando le prenotazioni arrivano da più canali</h2>

<p>Se prendi prenotazioni al banco e sul sito, una verifica fatta al mattino può essere già superata
quando richiami il cliente. Il calendario tiene conto solo delle conferme che hai inserito nel file.</p>

<p>Se vuoi gestire le disponibilità in un’unica applicazione web, scrivimi da quali canali ricevi
le prenotazioni e come organizzi ritiri e restituzioni.</p>
