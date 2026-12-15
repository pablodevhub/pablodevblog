<p>Il 15 marzo scade l’assicurazione di un furgone e, lo stesso giorno, va rinnovato il corso antincendio di
un dipendente. Chi segue i mezzi tiene il suo file Excel, chi organizza i corsi ne usa un altro.</p>

<p>Lascerei a entrambi i loro file. Se per preparare il riepilogo del lunedì devo ricopiare le date in un terzo
foglio, al primo rinvio di un corso avrò due date diverse e dovrò chiedere quale sia quella giusta.</p>

<p>Ho preparato uno scadenzario che legge le date dai due registri e le mette in ordine. Chi sposta il corso
corregge la data una volta sola, nel registro della formazione.</p>

<h2>Scarica i tre file Excel</h2>

<p>I dati sono fittizi. Salva i file nella stessa cartella, conservando i nomi originali.</p>

<ul>
    <li><a href="<?= $asset('mezzi.xlsx') ?>" download>
        <span class="icon icon-download" aria-hidden="true"></span> Mezzi aziendali (mezzi.xlsx)</a></li>
    <li><a href="<?= $asset('formazione.xlsx') ?>" download>
        <span class="icon icon-download" aria-hidden="true"></span> Corsi dei dipendenti (formazione.xlsx)</a></li>
    <li><a href="<?= $asset('scadenzario.xlsx') ?>" download>
        <span class="icon icon-download" aria-hidden="true"></span> Riepilogo (scadenzario.xlsx)</a></li>
</ul>

<p>Apri prima i due registri in Excel sul computer, poi lo scadenzario. Se Excel ti chiede di aggiornare
i collegamenti, controlla che puntino ai due file appena scaricati. Senza aggiornamento potresti vedere
ancora le date dell’ultimo salvataggio.</p>

<h2>Quali scadenze rientrano nei 30 giorni</h2>

<p>Nel foglio <strong>Riepilogo</strong> ho impostato il 1° marzo 2027 come data di partenza.
Così puoi confrontare il tuo risultato con l’esempio anche fra qualche mese.</p>

<p>Troverai <strong>cinque scadenze dal 1° al 31 marzo compresi</strong> e una sesta voce in cima all’elenco,
la revisione del Furgone 1 scaduta il 26 febbraio. Se filtrassi solo le date future, la mattina dopo la
scadenza sparirebbe proprio la revisione che mi sono dimenticato di prenotare.</p>

<p>Il tagliando dell’Auto 1, previsto per il 1° aprile, resta fuori. Per vederlo comparire, cambia la data
in <strong>C5</strong> dal 1° al 2 marzo. Per usare lo scadenzario ogni giorno, scrivi
<code>=OGGI()</code> nella stessa cella.</p>

<h2>Prova a spostare un corso</h2>

<ol>
    <li>Rimetti il 1° marzo 2027 in C5. Nel riepilogo cerca le due voci del 15 marzo.</li>
    <li>In <strong>formazione.xlsx</strong> cambia la data del corso antincendio in D9.
        Inserisci il 7 aprile 2027 e salva.</li>
    <li>Torna al riepilogo. Per il 15 marzo deve restare solo l’assicurazione del Furgone 2.
        Il totale delle scadenze nel periodo scende da cinque a quattro.</li>
</ol>

<p>Se il totale resta a cinque, apri il foglio <strong>Dati</strong> dello scadenzario e controlla D29.
Se leggi ancora 15 marzo, verifica il collegamento a formazione.xlsx e aggiorna i dati.</p>

<h2>Come usare i registri per la tua attività</h2>

<p>Sostituisci gli esempi nei due file di origine. Hai a disposizione le righe dalla 7 alla 26 di ciascun
registro. In B scrivi il nome del mezzo o il codice della persona, in C l’attività e in D la data.
Cancella il contenuto delle righe di esempio che non ti servono. Le righe oltre la 26 restano fuori dal riepilogo.</p>

<p>Il foglio Dati legge le stesse tre colonne da entrambi i file. Per ogni voce completa confronta la scadenza
con la data in C5 e con quella di 30 giorni dopo. A parità di data assegna a ciascuna voce una posizione diversa.
È il motivo per cui nel primo esempio vedi sia il corso sia l’assicurazione.</p>

<p>Quando rinnovi una polizza, sostituisci la vecchia data con la nuova. In questo modo perdi lo storico
dei rinnovi. Se ti serve conservarlo, tieni una copia del registro prima di modificarlo.</p>

<h2>Quando serve un promemoria automatico</h2>

<p>Per il controllo del lunedì mi basta aprire il riepilogo. Se invece il responsabile dei mezzi deve ricevere
un’email anche quando nessuno apre Excel, questi file da soli non possono avvisarlo.</p>

<p>Se vuoi assegnare le scadenze ai collaboratori e tenere traccia dei rinnovi, scrivimi indicando chi deve
ricevere l’avviso e con quanto anticipo. Da lì possiamo valutare un’applicazione web su misura.</p>
