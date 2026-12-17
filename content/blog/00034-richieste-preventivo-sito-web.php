<p>«Buongiorno, quanto costa noleggiare delle biciclette per il fine settimana?»</p>

<p>Se gestisci un noleggio, puoi rispondere con il listino. Per dire al cliente se hai le bici disponibili
e quanto spenderà, devi ancora sapere di quale fine settimana parla, quante bici gli servono e di che tipo.</p>

<p>Prima di cambiare il modulo di contatto, io rileggerei le ultime dieci richieste di preventivo.
Guarderei soprattutto <strong>la prima risposta che hai mandato a ciascun cliente</strong>.
Se in sette email hai chiesto per quali date gli serviva il noleggio, sai già quale domanda aggiungere al sito.</p>

<h2>Cosa scrivere prima del modulo di contatto</h2>

<p>Metti le indicazioni vicino al pulsante per chiedere il preventivo. Chi sta guardando le biciclette
a pedalata assistita potrebbe arrivare direttamente su quella pagina senza aver letto come funziona il noleggio.</p>

<p>Per esempio, un noleggio che offre anche la consegna potrebbe scrivere così:</p>

<p><em>Indicaci quante bici ti servono e per quali giorni. Puoi ritirarle in negozio oppure chiedere la consegna.
In questo caso scrivici anche il comune, così possiamo includere il trasporto nel preventivo.</em></p>

<p>Se ricevi poche richieste e ognuna è diversa, prova ad aggiungere queste due righe accanto al tuo indirizzo
email. Potresti già ottenere le informazioni che ti mancano senza introdurre un modulo.</p>

<h2>Confronta una richiesta libera con una guidata</h2>

<p>Prova a modificare i due esempi. Sotto ciascuno trovi il messaggio che leggerebbe il titolare del noleggio.
Nome ed email valgono per entrambi. Usa dati fittizi. La prova avviene nel browser e non invia nulla.</p>

<link rel="stylesheet" href="<?= $asset('richiesta.css') ?>">
<div id="richiesta" hidden>
    <div class="rq-pair">
        <label>Nome<input id="rq-name" value="Anna" autocomplete="off"></label>
        <label>Email<input id="rq-email" type="email" value="anna@example.com" autocomplete="off"></label>
    </div>
    <fieldset>
        <legend>1. Richiesta libera</legend>
        <label>Messaggio
            <textarea id="rq-free" rows="3">Quanto costa noleggiare delle biciclette per il fine settimana?</textarea>
        </label>
        <div class="rq-preview">
            <strong>Messaggio al noleggio</strong>
            <p id="rq-first"></p>
        </div>
    </fieldset>
    <fieldset>
        <legend>2. Richiesta guidata</legend>
        <div class="rq-pair">
            <label>Tipo di bici
                <select id="rq-bike">
                    <option>Bici da città</option>
                    <option>Bici elettrica</option>
                    <option>Mountain bike</option>
                </select>
            </label>
            <label>Quantità<input id="rq-qty" type="number" min="1" value="3"></label>
            <label>Dal<input id="rq-start" type="date" value="2027-05-15"></label>
            <label>Al<input id="rq-end" type="date" value="2027-05-16"></label>
            <label>Ritiro o consegna
                <select id="rq-mode">
                    <option>Ritiro in negozio</option>
                    <option>Consegna</option>
                </select>
            </label>
            <label hidden id="rq-place">Comune di consegna<input id="rq-town" autocomplete="off"></label>
        </div>
        <label>Note (facoltative)<textarea id="rq-notes" rows="2"></textarea></label>
        <div class="rq-preview">
            <strong>Messaggio al noleggio</strong>
            <p id="rq-second"></p>
        </div>
    </fieldset>
    <button type="button" id="rq-reset">Ripristina gli esempi</button>
</div>
<noscript><p>Attiva JavaScript per modificare gli esempi. Con il modulo guidato il titolare riceverebbe
una richiesta per tre bici da città dal 15 al 16 maggio 2027, con ritiro in negozio.</p></noscript>
<script src="<?= $asset('richiesta.js') ?>" defer></script>

<p>Con le date e la quantità puoi già controllare il calendario delle prenotazioni. Prova a scegliere
<strong>Consegna</strong>. Compare una domanda sul comune che puoi risparmiare a chi passa in negozio.</p>

<h2>Quali domande rendere obbligatorie</h2>

<p>Per ogni campo chiediti cosa faresti se il cliente lo lasciasse vuoto. Nel nostro esempio, senza il comune
non puoi calcolare il trasporto. Il numero civico, invece, può aspettare la conferma della prenotazione
se il costo dipende solo dalla zona.</p>

<p>Lo stesso criterio vale per i recapiti. Se mandi il preventivo via email, puoi lasciare il telefono facoltativo.
Se il cliente chiede di essere richiamato, il numero diventa indispensabile.</p>

<p>Lascia uno spazio per le richieste particolari. Una famiglia potrebbe aver bisogno di due bici da adulto
e una da bambino. Nel modulo di esempio si può scegliere un solo tipo di bici. Se nelle note trovi spesso
elenchi di questo genere, conviene permettere di aggiungere una seconda riga con tipo e quantità.</p>

<h2>Come capire se il nuovo modulo è utile</h2>

<p>Riprendi le dieci richieste iniziali e conta per quante hai dovuto chiedere informazioni prima di preparare
l'offerta. Ripeti il conteggio sulle prime dieci ricevute dopo la modifica. Annota anche cosa manca ancora.
È un confronto su pochi casi, utile per decidere quale domanda correggere.</p>

<p>Se vuoi realizzare un sito vetrina o migliorare la pagina dei contatti, scrivimi quale servizio offri
e quale domanda ti ritrovi a fare più spesso prima di preparare un preventivo.</p>
