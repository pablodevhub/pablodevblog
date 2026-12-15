<p>Un cliente ordina dieci scatole blu. In magazzino ne hai sette blu e quindici verdi.
Il cliente preferisce ritirare subito le sette blu e decidere più avanti se aspettare le altre tre.</p>

<p>Nel foglio dell’ordine terrei entrambi i numeri. Se correggo il dieci con un sette, la proforma viene
giusta, ma quando arriva il nuovo rifornimento non so più chi stava aspettando le scatole blu.</p>

<p>Ho preparato un modello Excel che recupera descrizione, disponibilità e prezzo dal codice prodotto.
Tu indichi la quantità concordata con il cliente e il foglio <strong>Proforma</strong> si compila
con i soli pezzi confermati.</p>

<p><a href="<?= $asset('ordine-proforma.xlsx') ?>" download>
    <span class="icon icon-download" aria-hidden="true"></span> Scarica il modello Excel per ordine e proforma</a></p>

<h2>Come passare dall’ordine alla fattura proforma</h2>

<p>Apri il file e segui l’esempio. Nomi, prezzi e quantità sono fittizi.</p>

<ol>
    <li>In <strong>Magazzino</strong> trovi un codice per ogni variante.
        Le scatole blu hanno il codice BX-B e quelle verdi BX-V. Costano entrambe 12 euro al pezzo.</li>
    <li>In <strong>Ordine</strong> seleziona il codice in B7. In D7 scrivi quanti pezzi ha chiesto il cliente.
        In E7 compare la disponibilità per quel colore.</li>
    <li>In F7 inserisci la quantità che il cliente ha accettato di ritirare.
        Nell’esempio sono sette pezzi. In G7 restano visibili i tre richiesti e ancora da confermare.</li>
    <li>Apri <strong>Proforma</strong>. Trovi una riga per sette scatole blu a 12 euro ciascuna,
        per un totale di <strong>84 euro prima delle imposte</strong>.</li>
</ol>

<p>Ho lasciato manuale la quantità da confermare. Se al cliente servono dieci scatole identiche per un
evento, potrebbe rinunciare all’intero ordine. In quel caso inserisci zero in F7.
Se non ci sono altri articoli confermati, il modello mostra <em>Verifica ordine</em> al posto del totale.</p>

<h2>Prova a cambiare la quantità disponibile</h2>

<p>Riparti dai valori iniziali e fai queste tre prove in sequenza.</p>

<table>
    <thead>
        <tr><th scope="col">Modifica</th><th scope="col">Risultato atteso</th></tr>
    </thead>
    <tbody>
        <tr><td>In Ordine porta F7 da 7 a 10.</td>
            <td>Compare <em>Verifica pezzi</em>. La proforma rimane senza importi perché mancano tre scatole.</td></tr>
        <tr><td>In Magazzino porta D7 da 7 a 10.</td>
            <td>Ora ci sono dieci scatole blu. La proforma riporta 120 euro e i residui scendono a zero.</td></tr>
        <tr><td>In Ordine riporta F7 a 7.</td>
            <td>Il totale torna a 84 euro, anche se in magazzino ci sono dieci scatole.</td></tr>
    </tbody>
</table>

<p>La colonna <strong>Residui</strong> indica quanti pezzi restano da discutere con il cliente.
Per capire se vale la pena aumentare le scorte, controllerei anche come si chiude la richiesta.
Se il cliente ritira le tre scatole la settimana dopo, hai posticipato una parte della vendita.</p>

<h2>Come usare il modello con i tuoi prodotti</h2>

<p>Salva una copia per ogni ordine. In Magazzino sostituisci le righe di esempio con i tuoi articoli.
Puoi inserire fino a 50 codici. In Ordine hai spazio per dieci righe. Compila solo le celle azzurre
delle colonne B, D e F. Se lo stesso codice compare due volte, somma le quantità in una sola riga
e cancella i tre valori dell’altra.</p>

<p>In Proforma completa i dati del fornitore e del cliente, il numero, la data, il riferimento
all’ordine e le condizioni di consegna e pagamento. Il modello non calcola l’IVA.
Controlla gli importi ed esporta in PDF solo il foglio Proforma. Conserva il PDF inviato,
perché modificando il prezzo in Magazzino cambia anche la proforma collegata.</p>

<h2>Quando due clienti chiedono gli stessi articoli</h2>

<p>Il file controlla un ordine alla volta. Se confermi sette scatole nella prima copia, la seconda
continua a mostrarle come disponibili finché non aggiorni la giacenza. Prima di accettare un altro ordine
controlla quanti pezzi hai già riservato.</p>

<p>Se più persone prendono ordini sullo stesso magazzino, scrivimi come registrate oggi le prenotazioni
dei prodotti. Possiamo valutare un’applicazione web che aggiorni le quantità disponibili a ogni conferma.</p>
