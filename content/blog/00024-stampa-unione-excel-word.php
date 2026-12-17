<p>Dieci persone devono frequentare lo stesso corso. Cinque sono attese al mattino in Aula Verde,
le altre al pomeriggio in Aula Blu. Se prepari le convocazioni copiando la prima lettera, è facile cambiare
il nome del destinatario e lasciare a tutti l’orario del mattino.</p>

<p>Con la <strong>stampa unione</strong> scrivi la lettera una volta sola. Word legge da Excel una riga
per ogni partecipante e inserisce nella convocazione il nome, il corso, la data, l’orario e l’aula.</p>

<h2>Scarica l’elenco Excel e il modello Word</h2>

<p>Per seguire l’esempio usa Word per desktop. I nomi e i dati del corso sono fittizi.</p>

<ul>
    <li><a href="<?= $asset('partecipanti.xlsx') ?>" download>
        <span class="icon icon-download" aria-hidden="true"></span> Elenco dei dieci partecipanti (Excel)</a></li>
    <li><a href="<?= $asset('convocazione.docx') ?>" download>
        <span class="icon icon-download" aria-hidden="true"></span> Convocazione con i campi già inseriti (Word)</a></li>
</ul>

<p>Apri il file Excel. La prima riga contiene i nomi delle colonne. Nella lettera ritrovi le stesse parole
tra virgolette, per esempio <strong>«Orario»</strong>. È il punto in cui Word inserirà l’orario di ciascun
partecipante. Chiudi Excel prima di collegare i due file.</p>

<h2>Come collegare il documento Word al foglio Excel</h2>

<ol>
    <li>Apri <strong>convocazione.docx</strong> e vai nella scheda <strong>Lettere</strong>.</li>
    <li>Seleziona <strong>Inizia stampa unione</strong> e scegli <strong>Lettere</strong>.</li>
    <li>Apri <strong>Seleziona destinatari</strong>, scegli di usare un elenco esistente
        e seleziona <strong>partecipanti.xlsx</strong>.</li>
    <li>Se Word ti chiede quale foglio usare, seleziona <strong>Partecipanti$</strong>.
        Lascia attiva l’opzione che indica che la prima riga contiene le intestazioni.</li>
    <li>Fai clic su <strong>Anteprima risultati</strong>. Al posto dei campi dovresti leggere
        il nome di Elena Riva e i dati del turno del mattino.</li>
</ol>

<p>Se preferisci usare una lettera che hai già scritto, collegala allo stesso elenco. Seleziona il nome
del destinatario nel testo e sostituiscilo con il campo <strong>Nome</strong> usando
<strong>Inserisci campo unione</strong>. Ripeti l’operazione per il cognome e gli altri dati che cambiano.
Scrivere a mano le virgolette attorno a una parola non crea il collegamento.</p>

<h2>Perché controllerei la quinta e la sesta lettera</h2>

<p>Di solito si dà un’occhiata alle prime due lettere. Qui avrebbero entrambe l’orario giusto anche se
avessi scritto le nove del mattino direttamente nel modello. Per accorgermi dell’errore andrei al punto
in cui cambia il turno.</p>

<p>Usa le frecce accanto ad <strong>Anteprima risultati</strong> e confronta queste due convocazioni
del 18 marzo 2027.</p>

<table>
    <thead>
        <tr><th scope="col">Lettera</th><th scope="col">Partecipante</th>
            <th scope="col">Orario</th><th scope="col">Aula</th></tr>
    </thead>
    <tbody>
        <tr><th scope="row">5</th><td>Sara Greco</td><td>9.00 – 12.00</td><td>Aula Verde</td></tr>
        <tr><th scope="row">6</th><td>Davide Conti</td><td>14.00 – 17.00</td><td>Aula Blu</td></tr>
    </tbody>
</table>

<p>Quando i dati corrispondono, apri <strong>Finalizza e unisci</strong>, scegli
<strong>Modifica singoli documenti</strong> e seleziona tutti i destinatari.
Word crea <strong>un unico documento con dieci lettere</strong>. Salvalo con un nome diverso dal modello.</p>

<h2>Come riutilizzare il modello per il prossimo corso</h2>

<p>Se una persona partecipa a due corsi, inseriscila due volte in Excel, una per ciascuna convocazione.
Ogni riga produce una lettera. Mantieni i nomi delle colonne e cancella le righe di esempio rimaste
prima di avviare la nuova unione.</p>

<p>Nel file di prova ho scritto la data in lettere perché deve comparire così nella convocazione.
Se ti serve anche calcolare quando rinnovare il corso, conserva la data come valore di Excel
nel registro della formazione. Trovi un esempio nella guida sullo scadenzario tra gli approfondimenti.</p>

<h2>Se devi inviare un PDF a ogni partecipante</h2>

<p>Salvando tutto il documento in PDF otterresti un file con le convocazioni di tutti.
Prima di inviare una lettera, verifica che il file contenga solo quella del destinatario.</p>

<p>Se prepari spesso queste comunicazioni e vuoi automatizzare la creazione, l’archiviazione e l’invio
dei singoli PDF, scrivimi indicando da dove prendi i dati e come organizzi oggi i documenti.</p>
