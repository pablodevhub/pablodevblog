<p>Tre negozi chiedono al magazzino 5, 7 e 1 bottiglia di passata. Il fornitore vende solo cartoni da sei.
Quanti ne ordini?</p>

<p>Se ogni negozio riceve cartoni interi, ne servono quattro. Uno per il primo negozio, due per il secondo
e uno per il terzo. Se invece la merce arriva in magazzino e puoi aprire i cartoni, ne bastano tre.
Distribuisci le 13 bottiglie richieste e te ne restano 5 per il prossimo giro.</p>

<p>Prima di riunire gli ordini chiederei quindi <strong>dove si possono dividere le confezioni</strong>.
Anche se il fornitore riceve un ordine unico, la risposta cambia la quantità da comprare.</p>

<p><a href="<?= $asset('ordini-fornitori.xlsx') ?>" download>
    <span class="icon icon-download" aria-hidden="true"></span>
    Scarica il modello Excel per gli ordini ai fornitori da più sedi</a></p>

<h2>Come raccogliere le richieste dei punti vendita</h2>

<p>Nel foglio <strong>Richieste</strong> trovi un esempio fittizio con tre negozi e due fornitori.
Il modello presume che la consegna avvenga in un magazzino centrale. Ogni sede indica quanti pezzi le mancano
dopo aver controllato le proprie scorte.</p>

<table>
    <caption>Richieste per la prossima consegna</caption>
    <thead>
        <tr><th scope="col">Prodotto</th><th scope="col">Centro</th><th scope="col">Nord</th>
            <th scope="col">Sud</th><th scope="col">Totale</th></tr>
    </thead>
    <tbody>
        <tr><th scope="row">Passata da 700 g</th><td>5</td><td>7</td><td>1</td><td>13</td></tr>
        <tr><th scope="row">Pelati da 400 g</th><td>6</td><td>0</td><td>6</td><td>12</td></tr>
        <tr><th scope="row">Farina da 1 kg</th><td>8</td><td>7</td><td>5</td><td>20</td></tr>
        <tr><th scope="row">Semola da 1 kg</th><td>2</td><td>3</td><td>0</td><td>5</td></tr>
    </tbody>
</table>

<p>Guarda lo zero nella colonna Nord. Il negozio ha controllato i pelati e ne ha abbastanza.
Se cancelli lo zero nella cella <strong>E8</strong>, il foglio interpreta la casella vuota come una risposta
ancora da ricevere. Compare «Verifica» e le righe del primo ordine restano vuote. Il secondo ordine è
ancora disponibile. Rimetti lo zero per completare la prova.</p>

<h2>Come preparare un ordine per ogni fornitore</h2>

<ol>
    <li>Salva una copia del file per la consegna che stai preparando. Nelle celle B5 e B13 inserisci i nomi
        dei due fornitori. Puoi usare fino a sei righe per ciascuno.</li>
    <li>Nelle colonne B e C scrivi il codice e la descrizione del prodotto. Se compri la stessa passata
        in due formati, assegna a ciascuno una riga e un codice distinto.</li>
    <li>In D, E e F inserisci i pezzi richiesti dalle tre sedi. In G indica quanti pezzi contiene un collo,
        cioè la confezione intera che puoi ordinare al fornitore. Lascia vuote le righe inutilizzate.</li>
    <li>Controlla nelle ultime tre colonne il totale dei pezzi richiesti, i colli da acquistare e i pezzi
        che avanzeranno dopo la distribuzione.</li>
</ol>

<p>Apri <strong>Ordine 1</strong>. Per Conserve Alba trovi tre cartoni di passata da sei bottiglie
e un cartone di pelati da dodici barattoli. In <strong>Ordine 2</strong> trovi solo i prodotti di Molino Prato,
due colli di farina e uno di semola.</p>

<p>Per comunicare le quantità, puoi esportare in PDF il solo foglio del fornitore e indicare nell'email
indirizzo e data di consegna. Conserva il foglio Richieste per chi dovrà dividere la merce fra le sedi.</p>

<h2>Come tenere conto dei pezzi avanzati</h2>

<p>Alla consegna successiva i tre negozi chiedono in tutto 17 bottiglie di passata. Se in magazzino ci sono
ancora le 5 della volta precedente, te ne servono 12. Puoi ordinare due cartoni.</p>

<p>Il modello calcola una consegna alla volta. Se hai scorte centrali, assegna prima i pezzi disponibili
alle sedi e inserisci nel foglio solo le quantità che restano da acquistare. Annota a chi hai destinato
le scorte, altrimenti quando prepari la merce rischi di lasciare fuori proprio quelle cinque bottiglie.</p>

<p>Se ogni settimana ricevi file diversi dai punti vendita e devi ricostruire a mano cosa ordinare,
scrivimi come raccogli le richieste e dove arriva la merce. Possiamo valutare un'applicazione web che
prepari gli ordini per i fornitori e le liste di consegna per le singole sedi.</p>
