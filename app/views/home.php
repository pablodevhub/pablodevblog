<?php $home = $config['home']; ?>
<section class="hero">
    <img class="portrait" src="<?= $link('assets/profilo.webp') ?>" width="1024" height="1024" alt="<?= escape($config['author']) ?>">
    <h1><?= escape($page['title']) ?></h1>
    <div class="hero-socials" role="group" aria-label="Social">
        <?php foreach (['linkedin' => 'LinkedIn', 'youtube' => 'YouTube'] as $key => $label): ?>
            <?php $target = $config['externalLinks'][$key]; ?>
            <a class="social-icon" aria-label="<?= escape($label) ?>"
                <?php if ($target !== ''): ?>
                    href="<?= escape($target) ?>" target="_blank" rel="noopener noreferrer"
                <?php else: ?>
                    role="link" aria-disabled="true"
                <?php endif; ?>
            >
                <span class="icon icon-<?= escape($key) ?>" aria-hidden="true"></span>
            </a>
        <?php endforeach; ?>
    </div>
    <?php if ($home['intro'] !== ''): ?>
        <p class="hero-description"><?= escape($home['intro']) ?></p>
    <?php endif; ?>
    <?php if ($home['services'] !== []): ?>
        <ul class="hero-services" aria-label="Servizi">
            <?php foreach ($home['services'] as $service): ?>
                <li><span class="icon icon-check2" aria-hidden="true"></span><?= escape($service) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <div class="hero-actions">
        <a class="button button-primary hero-button"
            <?php if ($config['email'] !== ''): ?>
                href="mailto:<?= str_replace('%40', '@', rawurlencode($config['email'])) ?>"
            <?php else: ?>
                role="link" aria-disabled="true"
            <?php endif; ?>
        >
            <span class="icon icon-envelope" aria-hidden="true"></span>
            <span><?= escape($config['email'] ?: 'Scrivimi') ?></span>
        </a>
        <a class="button hero-button" href="<?= $link(blogPath()) ?>">
            <span class="icon icon-book" aria-hidden="true"></span>
            <span>Leggi il blog</span>
        </a>
    </div>
</section>
