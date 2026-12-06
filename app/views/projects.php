<section class="projects-page">
    <h1><?= escape($page['title']) ?></h1>
    <div class="project-grid">
        <?php foreach ($page['projects'] as $project): ?>
            <article class="project-card">
                <div class="project-media project-media-<?= escape($project['media']) ?>">
                    <?php if (isset($project['image'])): ?>
                        <img src="<?= $link('assets/' . $project['image']) ?>" alt="<?= escape($project['imageAlt']) ?>">
                    <?php else: ?>
                        <svg aria-hidden="true" viewBox="0 0 120 90" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><rect x="8" y="9" width="104" height="72" rx="10"/><path d="M8 28h104M22 19h2m9 0h2m9 0h2m1 22L36 51l11 10m26-20 11 10-11 10m-9-23-8 26"/></svg>
                    <?php endif; ?>
                </div>
                <div class="project-content">
                    <h2><?= escape($project['name']) ?></h2>
                    <p><?= escape($project['description']) ?></p>
                    <a class="button project-link" href="<?= escape($project['url']) ?>" target="_blank" rel="noopener noreferrer"
                        aria-label="<?= escape($project['linkLabel'] . ': ' . $project['name'] . ' (nuova scheda)') ?>">
                        <?= escape($project['linkLabel']) ?> <span aria-hidden="true">↗</span>
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
