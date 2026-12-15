<?php
$tool = $page['view'] === 'tool';
$parent = $entry['service'];
$asset = static fn(string $file): string => $assetLink(contentAsset($entry, $file));
?>
<article class="reading-column info-page">
    <a class="back-link" href="<?= $link($tool ? sectionPath('strumenti') : servicePath($parent)) ?>">
        <?= $tool ? 'Tutti gli strumenti gratuiti' : escape(SERVICES[$parent]['title']) ?>
    </a>
    <header>
        <h1><?= escape($entry['title']) ?></h1>
        <p><?= escape($entry['description']) ?></p>
    </header>
    <div class="article-body">
        <?php require $entry['file']; ?>
    </div>
    <?php require __DIR__ . '/related.php'; ?>
    <?php if ($config['email'] !== ''): ?>
    <section class="service-call">
        <h2><?= $tool ? 'Ti serve una versione su misura?' : 'Parliamo del tuo progetto' ?></h2>
        <p><?= escape($entry['call'] ?? SERVICES[$parent]['call']) ?></p>
        <?php require __DIR__ . '/call-button.php'; ?>
    </section>
    <?php endif; ?>
</article>
