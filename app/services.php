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
        'sections' => [
            'Cosa trova chi visita il sito' => 'Per un artigiano, ad esempio, possiamo presentare i lavori svolti, le zone servite e le informazioni da inviare per chiedere un preventivo. Chi visita il sito dal telefono può chiamare direttamente dalla pagina del servizio.',
            'Come realizzo il sito' => 'Partiamo dai tuoi servizi, dai testi e dalle foto disponibili. Concordiamo le pagine e il percorso per contattarti. Preparo il sito, lo verifichiamo su computer e smartphone e lo pubblico sul dominio concordato.',
            'Manutenzione e aggiornamenti facoltativi' => 'Dopo la pubblicazione posso occuparmi di piccole modifiche a testi, contatti, orari e link. Valutiamo il costo in base alle tue esigenze. La creazione di nuove pagine o articoli e le modifiche alla struttura grafica richiedono un preventivo separato.',
        ],
        'quote' => 'Il prezzo varia in base al numero di pagine, ai materiali disponibili e alle funzioni richieste.',
        'call' => 'Parliamo di cosa offri, dei clienti che vuoi raggiungere e di quali informazioni servono prima di contattarti.',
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
