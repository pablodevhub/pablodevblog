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
                <?php if ($key === 'linkedin'): ?>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><path d="M6.5 8.5a2 2 0 1 0 0-4 2 2 0 0 0 0 4ZM5 10h3v10H5zm5 0h3v1.4a3.7 3.7 0 0 1 3.3-1.6c2.6 0 3.7 1.7 3.7 4.3V20h-3v-5.3c0-1.4-.5-2.2-1.8-2.2S13 13.4 13 14.8V20h-3z"/></svg>
                <?php else: ?>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><path d="M22 8a3.2 3.2 0 0 0-2.2-2.3C18 5.2 12 5.2 12 5.2s-6 0-7.8.5A3.2 3.2 0 0 0 2 8a34 34 0 0 0 0 8 3.2 3.2 0 0 0 2.2 2.3c1.8.5 7.8.5 7.8.5s6 0 7.8-.5A3.2 3.2 0 0 0 22 16a34 34 0 0 0 0-8Zm-12 7V9l5.2 3z"/></svg>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </div>
    <?php if ($home['intro'] !== ''): ?>
        <p class="hero-description"><?= escape($home['intro']) ?></p>
    <?php endif; ?>
    <?php if ($home['services'] !== []): ?>
        <ul class="hero-services" aria-label="Servizi">
            <?php foreach ($home['services'] as $service): ?>
                <li><span aria-hidden="true">✓</span><?= escape($service) ?></li>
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
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 8 8 6 8-6"/></svg>
            <span><?= escape($config['email'] ?: 'Scrivimi') ?></span>
        </a>
        <a class="button hero-button" href="<?= $link(blogPath()) ?>">
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 6v14m0-14c-3-3-6-3-9-2v14c3-1 6-1 9 2 3-3 6-3 9-2V4c-3-1-6-1-9 2z"/></svg>
            <span>Leggi il blog</span>
        </a>
    </div>
</section>
