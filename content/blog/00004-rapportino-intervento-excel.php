<p>Il 30 marzo Anna e Luca arrivano dal cliente alle nove e vanno via a mezzogiorno.
L’intervento è durato tre ore. Per quel lavoro l’azienda ha impiegato
<strong>sei ore di personale</strong>. Nel mio modello registro tre ore per Anna e tre per Luca. Così, a fine
mese, posso ricostruire il lavoro di ciascuno senza dover ricordare chi era presente.</p>

<p>Quanto addebitare al cliente dipende dagli accordi presi. Il foglio tiene il conto delle ore lavorate
e lascia a chi prepara la fattura la scelta di come valorizzarle.</p>

<p><a href="<?= $asset('rapportino-intervento.xlsx') ?>" download>
    <span class="icon icon-download" aria-hidden="true"></span> Scarica il modello gratuito di rapportino in Excel</a></p>

<h2>Un intervento iniziato a marzo e finito ad aprile</h2>

<p>Nel file trovi un esempio fittizio. L’Officina Girasole ha chiesto la manutenzione di un aspiratore.
Dopo il sopralluogo del 30 marzo, Anna prepara i pezzi in officina. Il 2 aprile i due tecnici tornano dal
cliente per il montaggio e la prova finale.</p>

<table>
    <caption>Ore lavorate per l’intervento INT-027</caption>
    <thead>
        <tr><th scope="col">Data</th><th scope="col">Attività</th><th scope="col">Anna</th>
            <th scope="col">Luca</th><th scope="col">Totale ore</th></tr>
    </thead>
    <tbody>
        <tr><th scope="row">30 marzo</th><td>Sopralluogo e misure</td><td>3</td><td>3</td><td>6</td></tr>
        <tr><th scope="row">31 marzo</th><td>Preparazione dei pezzi</td><td>2</td><td>0</td><td>2</td></tr>
        <tr><th scope="row">2 aprile</th><td>Montaggio e prova</td><td>2</td><td>1,5</td><td>3,5</td></tr>
    </tbody>
    <tfoot>
        <tr><th scope="row" colspan="2">Totale ore</th><td>7</td><td>4,5</td><td>11,5</td></tr>
    </tfoot>
</table>

<p>Se assegnassi tutte le ore al mese in cui chiudo il lavoro, nel riepilogo di marzo mancherebbe
un’intera giornata di lavoro da otto ore. È per questo che nel file ogni attività ha la sua data,
anche quando il cliente riceve una sola fattura.</p>

<h2>Come compilare il rapportino</h2>

<ol>
    <li>Apri <strong>Registro</strong>. Inserisci una riga per intervento con codice, cliente, descrizione
        e stato. Per un lavoro appena iniziato scegli <em>Aperto</em>. Conserva lo stesso codice anche se
        devi tornare dal cliente il mese successivo.</li>
    <li>In <strong>Ore</strong> riporta il codice e aggiungi una riga per ogni tecnico e giornata.
        Scrivi le ore in decimali. Per un’ora e trenta minuti inserisci <strong>1,5</strong>.</li>
    <li>In <strong>Materiali</strong> indica data, codice dell’intervento, materiale, quantità e unità
        di misura. Il 2 aprile i tecnici hanno usato un filtro e due metri di guarnizione.
        Inserisci le quantità una sola volta per tutta la squadra.</li>
    <li>Quando il lavoro è concluso e pronto per la fatturazione, torna in <strong>Registro</strong>
        e scegli <em>Da fatturare</em>. Dopo aver emesso la fattura passa a <em>Fatturato</em>.</li>
</ol>

<p>Per vedere le attività e i materiali di un solo lavoro, usa il filtro della colonna
<strong>Intervento</strong> nei rispettivi fogli. Se compare <em>Verifica ID</em> in colonna G,
controlla che il codice esista nel Registro e che compaia una volta sola.</p>

<h2>Come controllare il riepilogo di fine mese</h2>

<p>Nel foglio <strong>Riepilogo</strong> lascia il 2027 in C5. Dovresti leggere 8 ore a marzo e 3,5 ad aprile.
Sotto i totali trovi un solo intervento da fatturare. Il conteggio per stato comprende tutti gli anni,
così a gennaio restano visibili anche i lavori di dicembre ancora da fatturare.</p>

<p>Per fare una prova, cambia lo stato di INT-027 in <em>Fatturato</em>. Il numero dei lavori da fatturare
scende a zero e le ore dei due mesi restano al loro posto.</p>

<p>Per usare il modello con i tuoi dati, salva una copia e sostituisci l’anno e i nomi dei tecnici nelle celle
azzurre del Riepilogo. Le ore di chi ha un nome diverso finiscono nella colonna <em>Altri</em>.
Negli altri tre fogli cancella solo i valori di esempio nelle celle azzurre, lasciando intatte le formule.
Il file prevede 50 interventi, 200 righe per le ore e 200 per i materiali.</p>

<h2>Quando i tecnici compilano i rapportini dal telefono</h2>

<p>Se a fine giornata i tecnici mandano foto dei rapportini e qualcuno in ufficio ricopia tutto in Excel,
il passaggio che eliminerei per primo è la trascrizione. Chi ha fatto il lavoro può registrare ore e materiali
dal telefono, mentre l’amministrazione controlla gli interventi conclusi.</p>

<p>Se vuoi gestire questo passaggio con un’applicazione web su misura, scrivimi come raccogli oggi i rapportini
e quali dati servono a chi prepara le fatture.</p>
