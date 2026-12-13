<div class="project-grid">
    <?php foreach ($page['items'] as $project): ?>
        <article class="project-card">
            <?php require __DIR__ . '/project-media.php'; ?>
            <div class="project-content">
                <h2><?= escape($project['title']) ?></h2>
                <p><?= escape($project['description']) ?></p>
                <a class="button project-link" href="<?= $link(entryPath($project)) ?>"
                    aria-label="Scopri il progetto <?= escape($project['title']) ?>">
                    Scopri il progetto <span class="icon icon-arrow-right" aria-hidden="true"></span>
                </a>
            </div>
        </article>
    <?php endforeach; ?>
</div>
