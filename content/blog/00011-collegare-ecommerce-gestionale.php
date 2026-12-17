<p>Un cliente compra quattro sedie da 30 € e paga online. Nel gestionale trovi due ordini da 120 €,
ma il cliente ha pagato una volta sola. Qualcuno deve accorgersene prima che il magazzino spedisca otto sedie.</p>

<p>Può succedere se il gestionale salva l'ordine e la conferma di ricezione si perde.
Il negozio online invia di nuovo i dati e il gestionale crea un secondo ordine.</p>

<h2>Quali dati trasferire dal negozio al gestionale</h2>

<p>Prendi l'ultimo ordine che hai inserito a mano e segna quali dati hai copiato.
Per esempio, per preparare la spedizione ti servono il destinatario, l'indirizzo, i codici dei prodotti
e le quantità. Per ritrovare l'ordine quando il cliente ti scrive, conserva anche il numero che legge
nell'email di conferma.</p>

<p>Decidi poi <strong>quando far partire il lavoro in magazzino</strong>. Se aspetti la conferma del pagamento,
un ordine con bonifico ancora da ricevere deve restare in attesa. Se accetti anche il pagamento alla consegna,
per quegli ordini ti serve una regola diversa.</p>

<h2>Cosa succede se la notifica di pagamento arriva due volte?</h2>

<p>Nell'esempio il negozio invia al gestionale solo gli ordini pagati. Registra l'acquisto delle quattro sedie,
ripeti la notifica e poi simula il rimborso di una sedia. I dati sono fittizi e restano nel browser.
La simulazione non effettua pagamenti e non si collega a programmi esterni.</p>

<link rel="stylesheet" href="<?= $asset('ordine.css') ?>">
<div id="ordine-demo" hidden>
    <div class="ord-head">
        <strong>Ordine 1042 · 4 sedie</strong>
        <button type="button" id="ord-reset">Ricomincia</button>
    </div>
    <div class="ord-totals">
        <span>Ordini <strong id="ord-count">0</strong></span>
        <span>Pagato <strong id="ord-paid">0 €</strong></span>
        <span>Rimborsato <strong id="ord-refund">0 €</strong></span>
        <span>Incasso netto <strong id="ord-net">0 €</strong></span>
    </div>
    <div class="ord-actions">
        <button type="button" id="ord-pay">Registra pagamento di 120 €</button>
        <button type="button" id="ord-repeat" disabled>Ripeti notifica di pagamento</button>
        <button type="button" id="ord-return" disabled>Registra rimborso di 30 €</button>
    </div>
    <p role="status" aria-atomic="true" id="ord-status">In attesa del pagamento.</p>
</div>
<noscript><p>Attiva JavaScript per provare la simulazione. Il risultato è descritto qui sotto.</p></noscript>
<script src="<?= $asset('ordine.js') ?>" defer></script>

<p>Alla seconda notifica trovi ancora un solo ordine da 120 €. Dopo il rimborso restano 90 €.
Nel gestionale puoi ricostruire sia l'acquisto iniziale sia la restituzione dei 30 €.</p>

<p>Perché non basta ignorare tutti i messaggi con il numero 1042? Anche il rimborso riguarda quell'ordine.
Per distinguere le operazioni, il gestionale conserva il riferimento di ciascun pagamento e di ciascun rimborso.
Se il cliente restituisce una seconda sedia, i due rimborsi hanno lo stesso importo ma riferimenti diversi.
Vanno registrati entrambi.</p>

<h2>Come scegliere tra un collegamento già pronto e uno su misura</h2>

<p>Controlla prima se tra le integrazioni del tuo negozio online o del gestionale trovi già l'altro programma.
Verifica che il collegamento sia disponibile per le versioni e i piani che usi. Poi chiedi una prova
con un ordine come il tuo.</p>

<ul>
    <li>Se nel negozio una sedia ha tre varianti, arriva in magazzino il codice del colore giusto?</li>
    <li>Se manca il codice prodotto, dove vedi l'ordine sospeso e come lo recuperi dopo la correzione?</li>
    <li>Se il cliente annulla una parte dell'ordine prima della spedizione, chi aggiorna le quantità da preparare?</li>
</ul>

<p>Io chiederei di vedere soprattutto il recupero di un ordine rimasto in sospeso. Se per scoprire che ne manca
uno devi confrontare ogni sera i due elenchi, hai ancora un lavoro manuale da fare su tutti gli ordini.</p>

<p>Se il collegamento disponibile copre queste esigenze, partirei da quello. Se manca un passaggio,
valuterei quanto spesso capita. Per un'eccezione rara può bastare un avviso. Se invece ogni giorno devi
tradurre i codici del negozio in quelli del magazzino, può valere la pena automatizzare quella parte su misura.</p>

<h2>Cosa serve per valutare il lavoro</h2>

<p>Per chiedermi un preventivo, scrivimi quali programmi usi, quanti ordini gestisci in una settimana
e quale passaggio ripeti a mano. Aggiungi un esempio di ordine che ti crea difficoltà, senza dati dei clienti.</p>
