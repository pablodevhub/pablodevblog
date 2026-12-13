<?php $project = $page['entry']; ?>
<article class="reading-column project-detail">
    <a class="back-link" href="<?= $link(sectionPath($page['section'])) ?>">
        <span class="icon icon-arrow-left" aria-hidden="true"></span> Torna alla sezione <?= escape(SECTIONS[$page['section']]['title']) ?>
    </a>
    <header class="article-header">
        <h1><?= escape($page['title']) ?></h1>
        <p><?= escape($project['description']) ?></p>
    </header>
    <?php if ($page['section'] === 'progetti'): ?>
        <div class="article-body">
            <h2>Il problema</h2>
            <p><?= escape($project['problem']) ?></p>
            <h2>La soluzione</h2>
            <p><?= escape($project['solution']) ?></p>
            <h2>Funzionalità principali</h2>
            <ul>
                <?php foreach ($project['features'] as $feature): ?>
                    <li><?= escape($feature) ?></li>
                <?php endforeach; ?>
            </ul>
            <?php if (!empty($project['screenshots']) || isset($project['image'])): ?>
                <h2>Schermate del progetto</h2>
                <?php foreach ($project['screenshots'] ?? [$project['image'] => $project['imageAlt']] as $file => $caption): ?>
                    <figure>
                        <img src="<?= $assetLink(contentAsset($project, $file)) ?>" alt="<?= escape($caption) ?>" loading="lazy">
                        <figcaption><?= escape($caption) ?></figcaption>
                    </figure>
                <?php endforeach; ?>
            <?php endif; ?>
            <?php if (!empty($project['video'])): ?>
                <a class="button" href="<?= escape($project['video']) ?>">Guarda il video</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <?php require __DIR__ . '/project-media.php'; ?>
    <?php endif; ?>
    <?php foreach ($project['details'] ?? [] as $paragraph): ?>
        <p><?= escape($paragraph) ?></p>
    <?php endforeach; ?>
    <?php if (isset($project['url'])): ?>
        <a class="button" href="<?= escape($project['url']) ?>" target="_blank" rel="noopener noreferrer"
            aria-label="<?= escape($project['linkLabel'] . ' (nuova scheda)') ?>">
            <?= escape($project['linkLabel']) ?> <span class="icon icon-arrow-up-right" aria-hidden="true"></span>
        </a>
    <?php endif; ?>
    <?php require __DIR__ . '/related.php'; ?>
    <?php if ($page['section'] === 'progetti' && $config['email'] !== ''): ?>
        <section class="service-call">
            <h2>Parliamo del tuo progetto</h2>
            <p>Se ti serve una soluzione simile, raccontami come lavori oggi e cosa vorresti semplificare.</p>
            <?php require __DIR__ . '/call-button.php'; ?>
        </section>
    <?php endif; ?>
</article>
