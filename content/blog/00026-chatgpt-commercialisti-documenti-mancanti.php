<p>Lo studio ha chiesto cinque documenti e il cliente ha mandato cinque allegati. Uno degli estratti conto,
però, è di febbraio e la richiesta riguardava marzo. C’è anche un file chiamato
<em>scansione_24-03-2027.pdf</em>. La data coincide con quella di una fattura che aspettavi.</p>

<p>Prima di chiedere al cliente di rimandarti la fattura, aprirei quella scansione.
È il passaggio che terrei per me quando affido a ChatGPT il primo confronto tra i due elenchi.</p>

<h2>Prova con due elenchi di esempio</h2>

<p>Scarica i due file di testo. I dati sono fittizi e la lista dei documenti serve solo per questa esercitazione.</p>

<ul>
    <li><a href="<?= $asset('richiesti.txt') ?>" download>
        <span class="icon icon-download" aria-hidden="true"></span> Documenti richiesti dallo studio (TXT)</a></li>
    <li><a href="<?= $asset('ricevuti.txt') ?>" download>
        <span class="icon icon-download" aria-hidden="true"></span> Nomi degli allegati ricevuti (TXT)</a></li>
</ul>

<p>Apri una conversazione in ChatGPT e incolla il prompt qui sotto. Nello stesso messaggio, aggiungi il
contenuto dei due file, intestazioni comprese. Per fare la prova bastano questi elenchi.
Lascia fuori i documenti e i dati dei tuoi clienti.</p>

<h2>Il prompt per confrontare i documenti</h2>

<pre class="article-prompt"><code>Confronta l’elenco dei documenti richiesti con i nomi degli allegati ricevuti.
Hai solo i nomi dei file. Non puoi verificarne il contenuto.

Prepara una tabella con una riga per ogni documento richiesto.
Indica il file corrispondente, il motivo della scelta e uno di questi esiti:
- Riscontro nel nome, se i dati identificativi coincidono.
- Da verificare, se un file potrebbe corrispondere ma mancano informazioni.
- Mancante dall’elenco, se non trovi un candidato plausibile.

Controlla il periodo, le ultime cifre del conto e, per le fatture,
il fornitore e il numero. La sola data non basta per identificare una fattura.
Segnala a parte gli allegati che si riferiscono a un periodo diverso.

Infine scrivi una breve email al cliente per i soli documenti mancanti
dall’elenco. Lascia i dubbi in una nota interna, fuori dall’email.
Non aggiungere scadenze o obblighi.</code></pre>

<h2>Come controllare la risposta di ChatGPT</h2>

<p>Questa è una possibile risposta, abbreviata per facilitare il confronto con la tua.</p>

<table>
    <thead>
        <tr><th scope="col">Documento</th><th scope="col">Esito</th><th scope="col">Motivo</th></tr>
    </thead>
    <tbody>
        <tr><th scope="row">Conto 1842</th><td>Riscontro nel nome</td><td>Conto e mese coincidono.</td></tr>
        <tr><th scope="row">Conto 7260</th><td>Mancante dall’elenco</td>
            <td>Il file del conto 7260 riguarda febbraio. Serve marzo.</td></tr>
        <tr><th scope="row">Fattura 48</th><td>Riscontro nel nome</td>
            <td>Il nome riporta Carta Blu, il numero 48 e il 12 marzo.</td></tr>
        <tr><th scope="row">Fattura 63</th><td>Da verificare</td>
            <td>La scansione del 24 marzo non indica il fornitore né il numero.</td></tr>
        <tr><th scope="row">Riepilogo incassi</th><td>Riscontro nel nome</td>
            <td>Il foglio Excel riporta marzo 2027.</td></tr>
    </tbody>
</table>

<p>Controlla soprattutto le righe del conto 7260 e della fattura 63. Se ChatGPT considera ricevuto
l’estratto conto perché riconosce le ultime quattro cifre, ha trascurato il mese.
Se considera ricevuta la fattura perché riconosce la data, ha dato per certo un abbinamento possibile.</p>

<p>Per vedere quanto incide il nome di un file, sostituisci nell’elenco
<em>scansione_24-03-2027.pdf</em> con <em>Carta_Blu_fattura_63_24-03-2027.pdf</em> e ripeti la prova.
Ora dovresti trovare quattro riscontri e un solo documento mancante. Il contenuto della scansione
è rimasto identico. È cambiato solo quello che si può dedurre dal nome.</p>

<h2>La bozza di email al cliente</h2>

<p>Immagina di aver aperto la scansione e di aver verificato che contiene la fattura 63.
Resta da chiedere un solo documento.</p>

<blockquote>
    <p><strong>Oggetto</strong> — Estratto conto di marzo 2027, conto 7260</p>
    <p>Buongiorno,</p>
    <p>grazie per i documenti. Per il conto che termina con 7260 abbiamo ricevuto l’estratto di febbraio.
    Può inviarci anche quello di marzo 2027?</p>
    <p>Grazie e buona giornata.</p>
</blockquote>

<p>Se invece la scansione contiene un altro documento, aggiungi alla stessa email la richiesta della
fattura 63 di Carta Blu del 24 marzo. In questo modo il cliente riceve una sola comunicazione.</p>

<h2>Quando basta un confronto automatico</h2>

<p>Se puoi decidere come vengono nominati gli allegati, partirei da lì. Per esempio, con un nome che riporta
sempre conto, anno e mese, un foglio Excel può già segnalare quali estratti mancano.
Userei l’AI quando ogni cliente descrive i documenti a modo suo e serve una prima lista dei casi dubbi.</p>

<p>Se vuoi organizzare una sessione pratica di formazione AI per il tuo studio, scrivimi quale controllo
ripetete più spesso. Possiamo preparare un’esercitazione con dati fittizi adatta al vostro lavoro.</p>
