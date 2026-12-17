<p>La polizza del Furgone 2 scade il 15 marzo. Il responsabile riceve un promemoria il 13 febbraio,
rinnova la polizza il 5 marzo e tre giorni dopo riceve un’altra email che gli chiede di rinnovarla.</p>

<p>Per evitare il secondo messaggio, prima di ogni invio controllerei se il rinnovo risulta già registrato.
È un buon criterio anche per decidere quale strumento usare. Se gestisci da solo due o tre polizze,
probabilmente ti basta un calendario. Se i rinnovi li seguono più persone, serve un posto dove tutti
possano vedere chi ha già provveduto.</p>

<h2>Come ricevere un avviso anche con Excel chiuso</h2>

<p>Una formula può indicarti quanti giorni mancano alla scadenza quando consulti il foglio.
Per ricevere un’email anche con il computer spento, puoi affidare il controllo a un servizio online.</p>

<p>Se usi un calendario online che permette gli avvisi via email, crea un evento per la scadenza e
imposta i promemoria. Quando rinnovi la polizza, aggiorna la data dell’evento. Se tieni le scadenze
anche in Excel, dovrai ricordarti di modificare entrambe le date.</p>

<p>Se invece vuoi continuare ad aggiornare solo Excel, puoi impostare un controllo giornaliero.
Per esempio, con un account aziendale Microsoft compatibile puoi usare Power Automate.
Il file deve essere raggiungibile dal servizio anche quando chiudi Excel.</p>

<ol>
    <li>Salva il file su OneDrive per le aziende o SharePoint. Organizza i dati in una tabella Excel con
        una riga per scadenza e colonne per descrizione, data, email del responsabile e data del rinnovo.</li>
    <li>In Power Automate crea un flusso cloud pianificato. Scegli un orario, per esempio le 8 di ogni
        mattina, e imposta il fuso orario italiano.</li>
    <li>Con Excel Online (Business) usa l’azione che elenca le righe della tabella. Per ogni riga
        ancora da rinnovare confronta la data di oggi con le date degli avvisi.</li>
    <li>Quando le date coincidono, invia l’email al responsabile. Registra quale avviso hai spedito per
        quella scadenza, così puoi evitare di ripeterlo se il controllo riparte lo stesso giorno.</li>
</ol>

<p>Per configurare il flusso puoi consultare le istruzioni Microsoft sulla
<a href="https://learn.microsoft.com/it-it/power-automate/run-scheduled-tasks">pianificazione</a>
e sul <a href="https://learn.microsoft.com/en-us/connectors/excelonlinebusiness/">collegamento a Excel</a>.</p>

<h2>Simula gli avvisi per il rinnovo di una polizza</h2>

<p>Prova l’esempio del Furgone 2. Apri una data per leggere l’email prevista, poi premi
<strong>Simula il rinnovo</strong>. Puoi cambiare le date e il responsabile anche dopo la prova.</p>

<link rel="stylesheet" href="<?= $asset('avvisi.css') ?>">
<div id="avvisi" hidden>
    <div class="av-top">
        <strong>Polizza del Furgone 2</strong>
        <button type="button" id="av-reset">Ripristina esempio</button>
    </div>
    <p>Simulazione con dati fittizi. Nessuna email viene inviata. I dati restano nel browser.</p>
    <div class="av-fields">
        <label>Scadenza
            <input id="av-due" type="date" min="1901-01-01" max="9998-12-31" required value="2027-03-15">
        </label>
        <label>Responsabile
            <select id="av-person">
                <option value="Anna">Anna · Mezzi</option>
                <option value="Luca">Luca · Amministrazione</option>
                <option value="Sara">Sara · Direzione</option>
            </select>
        </label>
        <label>Primo avviso (giorni prima)
            <input id="av-first" type="number" min="1" max="365" value="30" required>
        </label>
        <label>Secondo avviso (giorni prima)
            <input id="av-second" type="number" min="1" max="364" value="7" required>
        </label>
    </div>
    <p>Se il rinnovo manca, il sistema prevede anche un avviso il giorno della scadenza e un sollecito
        sette giorni dopo.</p>
    <div class="av-fields">
        <label>Rinnovo registrato il
            <input id="av-renewal" type="date" min="1900-01-01" max="9999-12-31" value="2027-03-05" required>
        </label>
        <button type="button" id="av-toggle" class="button button-primary">Simula il rinnovo</button>
    </div>
    <p id="av-status" role="status" aria-atomic="true"></p>
    <div id="av-calendar"></div>
</div>
<noscript><p>Attiva JavaScript per provare il simulatore. Qui sotto trovi il risultato dell’esempio.</p></noscript>
<script src="<?= $asset('avvisi.js') ?>" defer></script>

<h2>Quali email partono dopo il rinnovo</h2>

<p>Nell’esempio il primo avviso parte il 13 febbraio. Con il rinnovo registrato il 5 marzo,
il responsabile non riceve i messaggi dell’8, del 15 e del 22 marzo.</p>

<p>Ora sposta il rinnovo al 16 marzo. Restano tre avvisi già inviati e salta solo il sollecito del 22.
Il simulatore presume che il rinnovo sia registrato prima del controllo del mattino.
Se lo registri alle 10 e l’email è partita alle 8, il responsabile la riceve comunque.</p>

<p>Terrei separate la data in cui qualcuno ha letto il promemoria e quella in cui ha completato il rinnovo.
Può passare una settimana fra la richiesta di un preventivo e la conferma della polizza.
In quei giorni il secondo avviso può ancora servire.</p>

<h2>Come tenere traccia del prossimo rinnovo</h2>

<p>Se vuoi conservare lo storico, lascia la vecchia riga con la data del rinnovo e aggiungine una
con la nuova scadenza. Prima di attivare gli invii per i collaboratori, prova il flusso con il tuo
indirizzo e verifica anche cosa succede quando lo esegui due volte.</p>

<p>Se più persone gestiscono le stesse scadenze e vuoi riunire documenti, responsabilità e avvisi
in un’applicazione web, scrivimi chi registra il rinnovo e chi deve ricevere i promemoria.</p>
