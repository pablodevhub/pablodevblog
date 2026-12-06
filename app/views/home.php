<section class="hero">
    <?php // Replace this asset and update its intrinsic dimensions when changing the portrait. ?>
    <img class="portrait" src="<?= $link('assets/profilo.webp') ?>" width="1024" height="1024" alt="Foto di profilo">
    <div class="hero-intro">
        <h1><?= escape($page['title']) ?></h1>
        <p class="hero-subtitle"><?= escape($page['subtitle']) ?></p>
        <p class="hero-description"><?= escape($page['intro']) ?></p>
    </div>
    <div class="hero-actions">
        <?php if ($config['email'] !== ''): ?>
            <a class="button button-primary" href="mailto:<?= str_replace('%40', '@', rawurlencode($config['email'])) ?>">Scrivimi</a>
        <?php else: ?>
            <button type="button" class="button button-primary" disabled>Scrivimi</button>
        <?php endif; ?>
        <a class="button" href="<?= $link(blogPath()) ?>">Leggi il blog <span aria-hidden="true">→</span></a>
    </div>
</section>
