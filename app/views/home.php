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
