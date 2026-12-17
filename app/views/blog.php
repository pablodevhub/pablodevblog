<ul class="article-list">
    <?php foreach ($page['items'] as $article): ?>
        <li>
            <article class="has-featured-image">
                <?php require __DIR__ . '/featured-image.php'; ?>
                <div>
                    <h2><a href="<?= $link(entryPath($article)) ?>"><?= escape($article['title']) ?></a></h2>
                    <?php if ($article['category'] === 'project'): ?>
                        <span class="project-label">Progetto</span>
                    <?php endif; ?>
                    <time datetime="<?= escape($article['date']) ?>"><?= displayDate($article['date']) ?></time>
                    <p><?= escape($article['description']) ?></p>
                </div>
            </article>
        </li>
    <?php endforeach; ?>
</ul>
