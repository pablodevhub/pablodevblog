<article class="reading-column info-page">
    <header>
        <h1>Servizi web e intelligenza artificiale</h1>
        <p>Seguo direttamente il tuo progetto, dalla prima chiamata alla messa online. Lavoro da Milano e da remoto in tutta Italia.</p>
    </header>
    <?php foreach (SERVICES as $slug => $service): ?>
        <section class="service-summary">
            <h2><?= escape($service['title']) ?></h2>
            <p><?= escape($service['description']) ?></p>
            <strong><?= servicePrice($service) ?></strong>
            <a class="button" href="<?= $link(servicePath($slug)) ?>" aria-label="Scopri il servizio <?= escape($service['title']) ?>">Scopri il servizio <span class="icon icon-arrow-right" aria-hidden="true"></span></a>
        </section>
    <?php endforeach; ?>
    <?php require __DIR__ . '/service-costs.php'; ?>
    <section class="service-call">
        <h2>Call gratuita di 30 minuti</h2>
        <p>Descrivimi cosa vuoi ottenere. Valutiamo insieme da dove partire e quali costi prevedere.</p>
        <?php require __DIR__ . '/call-button.php'; ?>
    </section>
</article>
