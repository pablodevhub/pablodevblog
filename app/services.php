<?php

declare(strict_types=1);

const SERVICES = [
    'applicazioni-web-su-misura' => [
        'icon' => 'code-slash',
        'title' => 'Applicazioni web su misura',
        'seoTitle' => 'Sviluppo applicazioni web su misura a Milano',
        'description' => 'Porto in un’unica applicazione le attività che oggi gestisci con fogli Excel, email e messaggi. Puoi seguirle dal browser insieme ai tuoi collaboratori.',
        'price' => 499,
        'sections' => [
            'Un esempio di prima versione' => 'Per seguire le richieste dei clienti può bastare un registro condiviso. Inserisci il cliente, la scadenza e lo stato della richiesta. Apri l’elenco e filtri le pratiche ancora da gestire. Se in seguito ti servono notifiche o report, possiamo aggiungerli.',
        ],
        'steps' => [
            'Analisi' => 'Mi mostri come lavori e individuiamo i passaggi che richiedono più tempo.',
            'Progettazione' => 'Definiamo le schermate, i dati e le funzioni da includere nella prima versione.',
            'Sviluppo' => 'Realizzo l’applicazione e le eventuali integrazioni concordate con gli strumenti che usi già.',
            'Verifica e rilascio' => 'Proviamo i flussi di lavoro insieme prima della messa online.',
        ],
        'quote' => 'Il costo dipende dalle funzioni, dai permessi di accesso e dalle integrazioni. Definiamo insieme cosa rientra nella prima versione prima di iniziare.',
        'call' => 'Raccontami come gestisci oggi una pratica o una richiesta. Valutiamo se conviene intervenire sugli strumenti che usi già o creare un’applicazione.',
    ],
    'realizzazione-siti-web' => [
        'icon' => 'window',
        'title' => 'Siti web vetrina',
        'seoTitle' => 'Realizzazione siti web vetrina per professionisti e imprese',
        'description' => 'Realizzo siti vetrina che spiegano cosa offri, mostrano esempi del tuo lavoro e aiutano chi ti cerca a chiederti un preventivo o un appuntamento.',
        'price' => 299,
        'lastModified' => '2026-12-15',
        'sections' => [
            'La tua attività in una pagina' => 'Partiamo dalle informazioni che i clienti ti chiedono più spesso. Per esempio, in quali zone lavori, come si prenota un appuntamento o cosa ti serve per preparare un preventivo. Mettiamo le risposte accanto ai servizi, con un modo semplice per chiamarti o scriverti.',
            'Testi e foto' => 'Puoi mandarmi i tuoi testi oppure posso scriverli io e farteli approvare prima della pubblicazione. Ti consiglio di usare foto reali. Anche uno scatto fatto con il telefono può dare più fiducia a chi vuole vedere come lavori. Se ti mancano immagini, posso crearne con l’intelligenza artificiale.',
            'Facilità d’uso e visibilità' => 'Preparo il sito per computer e smartphone. Organizzo titoli e testi per aiutare i motori di ricerca a capire cosa offri. Per renderlo accessibile curo il contrasto, le descrizioni delle immagini e la navigazione da tastiera.',
            'Pubblicazione ed email' => 'Ti aiuto a scegliere il servizio che ospiterà il sito e lo pubblico all’indirizzo che hai scelto. Se il piano lo prevede, configuro anche la tua casella di posta, per esempio info@latuaattivita.it.',
        ],
        'priceHeading' => 'Quanto costa un sito vetrina?',
        'quote' => 'Il prezzo di partenza comprende una pagina con i servizi descritti sopra e un mese di piccoli aggiornamenti. Se vuoi più pagine, il costo aumenta in base al loro numero e alla complessità.',
        'externalCosts' => 'Paghi a parte il nome del sito (dominio) e lo spazio che lo ospita, anche al rinnovo. Ti segnalo prima gli eventuali costi per funzioni aggiuntive, abbonamenti o servizi di intelligenza artificiale a consumo.',
        'updates' => [
            'Primo mese incluso' => 'Per un mese dalla pubblicazione puoi chiedermi piccole modifiche ai contenuti senza costi aggiuntivi. Per esempio, posso correggere un testo, cambiare una foto o aggiornare gli orari.',
            'Dal secondo mese' => 'Se vuoi che continui a tenere aggiornato il sito, possiamo concordare un costo mensile a parte in base al lavoro previsto. Il servizio è facoltativo.',
        ],
        'updatesExtra' => 'Per nuove pagine, articoli o modifiche alla grafica preparo sempre un preventivo separato.',
        'call' => 'Per un preventivo, raccontami quali servizi vuoi presentare e quali testi e foto hai già. Valutiamo insieme se basta una pagina.',
    ],
    'integrazione-intelligenza-artificiale' => [
        'icon' => 'sparkles',
        'title' => 'Formazione e integrazione AI',
        'seoTitle' => 'Formazione e integrazione AI per professionisti e imprese',
        'description' => 'Ti insegno a usare l’intelligenza artificiale nelle attività quotidiane e sviluppo integrazioni con i software che usi al lavoro. Puoi scegliere uno o entrambi i servizi.',
        'sections' => [
            'Formazione pratica' => 'Lavoriamo su esempi del tuo settore, individualmente o con il tuo team. Per esempio, partiamo da una richiesta di preventivo e prepariamo una bozza di risposta. Impari a scegliere quali dati condividere, dare istruzioni chiare e controllare il risultato prima di usarlo.',
            'Integrazione nei tuoi strumenti' => 'Se ricevi molte richieste, posso collegare l’AI al tuo gestionale per estrarre i dati dalle email, segnalare informazioni mancanti e preparare una risposta da approvare. Verifichiamo prima quali collegamenti consente il software e quali passaggi vuoi controllare di persona.',
        ],
        'quote' => 'Per la formazione considero gli obiettivi, il numero di partecipanti e la durata. Per le integrazioni valuto i software coinvolti, il volume delle richieste e le verifiche necessarie.',
        'call' => 'Partiamo da un’attività che ripeti spesso e valutiamo insieme se può esserti utile una sessione pratica, un’integrazione o entrambe.',
    ],
];

function servicePath(string $slug): string
{
    return "/servizi/$slug/";
}

function servicePrice(array $service): string
{
    return isset($service['price']) ? 'Da ' . $service['price'] . ' €' : 'Su preventivo';
}
