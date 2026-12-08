<section class="projects-page">
    <h1><?= escape($page['title']) ?></h1>
    <div class="project-grid">
        <?php foreach ($page['projects'] as $project): ?>
            <article class="project-card">
                <div class="project-media project-media-<?= escape($project['media']) ?>">
                    <?php if (isset($project['image'])): ?>
                        <img src="<?= $link('assets/' . $project['image']) ?>" alt="<?= escape($project['imageAlt']) ?>">
                    <?php else: ?>
                        <span class="icon icon-window" aria-hidden="true"></span>
                    <?php endif; ?>
                </div>
                <div class="project-content">
                    <h2><?= escape($project['name']) ?></h2>
                    <p><?= escape($project['description']) ?></p>
                    <a class="button project-link" href="<?= escape($project['url']) ?>" target="_blank" rel="noopener noreferrer"
                        aria-label="<?= escape($project['linkLabel'] . ': ' . $project['name'] . ' (nuova scheda)') ?>">
                        <?= escape($project['linkLabel']) ?> <span class="icon icon-arrow-up-right" aria-hidden="true"></span>
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
