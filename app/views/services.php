<article class="reading-column info-page">
    <header>
        <h1>Applicazioni web su misura</h1>
        <p>Realizzo applicazioni web per professionisti e piccole imprese che vogliono semplificare un processo di lavoro. Possiamo partire da un foglio di calcolo difficile da mantenere, da dati sparsi in più strumenti o da attività ripetitive che oggi richiedono controlli manuali.</p>
        <p>Un’applicazione può, per esempio, raccogliere richieste, tenere traccia delle pratiche o generare report dai dati già inseriti. Definiamo insieme le funzioni utili per la prima versione e valuto come farla dialogare con gli strumenti che usi già.</p>
    </header>

    <section>
        <h2>Cosa comprende il servizio</h2>
        <ol class="service-workflow" role="list">
            <li>
                <span class="service-step" aria-hidden="true">1</span>
                <div>
                    <h3>Analisi</h3>
                    <p>Esame del flusso di lavoro, degli strumenti in uso e dei requisiti della prima versione.</p>
                </div>
            </li>
            <li>
                <span class="service-step" aria-hidden="true">2</span>
                <div>
                    <h3>Progettazione</h3>
                    <p>Definizione delle schermate, dei dati da gestire e dei passaggi principali.</p>
                </div>
            </li>
            <li>
                <span class="service-step" aria-hidden="true">3</span>
                <div>
                    <h3>Sviluppo</h3>
                    <p>Realizzazione dell’applicazione con le funzionalità concordate.</p>
                </div>
            </li>
            <li>
                <span class="service-step" aria-hidden="true">4</span>
                <div>
                    <h3>Verifica e rilascio</h3>
                    <p>Test dei flussi concordati e messa online dell’applicazione.</p>
                </div>
            </li>
        </ol>
        <div class="service-price">
            <h3><span>Prezzo di partenza a progetto</span> <strong>499 €</strong></h3>
            <p>Il preventivo dipende dalle funzionalità richieste, dalle eventuali integrazioni e dalla complessità del progetto. Concordiamo il prezzo prima di iniziare lo sviluppo.</p>
        </div>
    </section>

    <section class="service-call">
        <h2>Call gratuita di 30 minuti</h2>
        <p>Durante la call mi racconti come lavori oggi, quali strumenti usi e dove perdi più tempo. Ti aiuto a individuare da dove partire e, se un’applicazione su misura è adatta alle tue esigenze, ti propongo una soluzione specifica e i passi per realizzarla.</p>
        <?php if ($config['email'] !== ''): ?>
            <a class="button button-primary" href="mailto:<?= str_replace('%40', '@', rawurlencode($config['email'])) ?>?subject=<?= rawurlencode('Richiesta di una call gratuita') ?>">
                <span class="icon icon-envelope" aria-hidden="true"></span> Richiedi una call gratuita
            </a>
        <?php endif; ?>
    </section>

    <section>
        <h2>Altri servizi</h2>
        <dl class="service-list">
            <dt>Formazione e integrazione AI in azienda</dt>
            <dd>Formazione pratica per il team e integrazione dell’intelligenza artificiale nei flussi di lavoro in cui può ridurre attività ripetitive.</dd>
            <dt>Siti web vetrina</dt>
            <dd>Realizzazione di siti per presentare l’attività, spiegare i servizi e permettere ai potenziali clienti di contattarti.</dd>
            <dt>Consulenza informatica</dt>
            <dd>Valutazione di strumenti e soluzioni digitali, confronto su un progetto o supporto per un problema tecnico. <strong>A partire da 90 € l’ora.</strong></dd>
        </dl>
    </section>
</article>
