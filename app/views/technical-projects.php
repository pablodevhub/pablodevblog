<section class="projects-page">
    <h1><?= escape($page['title']) ?></h1>
    <p class="listing-intro"><?= escape($page['description']) ?></p>
    <div class="project-grid">
        <?php foreach ($page['items'] as $slug => $project): ?>
            <article class="project-card" id="<?= escape($slug) ?>">
                <?php require __DIR__ . '/project-media.php'; ?>
                <div class="project-content">
                    <h2><?= escape($project['title']) ?></h2>
                    <p><?= escape($project['description']) ?></p>
                    <a class="button project-link" href="<?= escape($project['url']) ?>"
                        target="_blank" rel="noopener noreferrer"
                        aria-label="<?= escape($project['linkLabel'] . ' · ' . $project['title'] . ' (nuova scheda)') ?>">
                        <?= escape($project['linkLabel']) ?>
                        <span class="icon icon-arrow-up-right" aria-hidden="true"></span>
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
