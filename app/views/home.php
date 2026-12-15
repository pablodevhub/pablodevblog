<section class="hero">
    <img class="portrait" src="<?= $assetLink('profilo.webp') ?>" width="1024" height="1024" alt="">
    <h1>Applicazioni web su misura per professionisti</h1>
    <p class="hero-description"><?= escape($config['home']['intro']) ?></p>
    <div class="hero-actions">
        <?php require __DIR__ . '/call-button.php'; ?>
        <a class="button" href="<?= $link('/servizi/') ?>">Scopri i servizi</a>
    </div>
    <ul class="hero-services" aria-label="Servizi">
        <?php foreach (SERVICES as $slug => $service): ?>
            <li>
                <a href="<?= $link(servicePath($slug)) ?>">
                    <span class="icon icon-<?= escape($service['icon']) ?>" aria-hidden="true"></span>
                    <span><?= escape($service['title']) ?></span>
                    <span class="icon icon-arrow-right" aria-hidden="true"></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
<?php foreach ($page['highlights'] ?? [] as $section => $cards): ?>
    <section class="home-group">
        <h2><?= escape(['progetti' => 'Progetti in evidenza', 'strumenti' => 'Strumenti gratuiti', 'blog' => 'Ultimi articoli'][$section]) ?></h2>
        <?php require __DIR__ . '/cards.php'; ?>
        <a href="<?= $link(sectionPath($section)) ?>"><?= escape(['progetti' => 'Tutti i progetti', 'strumenti' => 'Tutti gli strumenti', 'blog' => 'Tutti gli articoli'][$section]) ?></a>
    </section>
<?php endforeach; ?>
<?php if (!empty($page['highlights']) && $config['email'] !== ''): ?>
    <section class="home-group home-contact">
        <h2>Hai un progetto in mente?</h2>
        <p>Raccontami come lavori. In una call gratuita di 30 minuti valutiamo insieme da dove partire.</p>
        <?php require __DIR__ . '/call-button.php'; ?>
    </section>
<?php endif; ?>
