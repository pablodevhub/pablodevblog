<?php $service = SERVICES[$page['service']]; ?>
<article class="reading-column info-page">
    <a class="back-link" href="<?= $link('/servizi/') ?>">Tutti i servizi</a>
    <header>
        <h1><?= escape($service['title']) ?></h1>
        <p><?= escape($service['description']) ?></p>
    </header>
    <?php foreach ($service['sections'] as $heading => $text): ?>
        <section>
            <h2><?= escape($heading) ?></h2>
            <p><?= escape($text) ?></p>
        </section>
    <?php endforeach; ?>
    <?php if (isset($service['steps'])): ?>
        <section>
            <h2>Come lavoro</h2>
            <ol class="service-workflow" role="list">
                <?php $step = 0; foreach ($service['steps'] as $heading => $text): ?>
                    <li>
                        <span class="service-step" aria-hidden="true"><?= ++$step ?></span>
                        <div><h3><?= escape($heading) ?></h3><p><?= escape($text) ?></p></div>
                    </li>
                <?php endforeach; ?>
            </ol>
        </section>
    <?php endif; ?>
    <section class="service-price">
        <h2>Quanto costa</h2>
        <strong><?= servicePrice($service) ?></strong>
        <p><?= escape($service['quote']) ?></p>
        <?php require __DIR__ . '/service-costs.php'; ?>
    </section>
    <?php require __DIR__ . '/related.php'; ?>
    <section class="service-call">
        <h2>Call gratuita di 30 minuti</h2>
        <p><?= escape($service['call']) ?></p>
        <?php require __DIR__ . '/call-button.php'; ?>
    </section>
</article>
