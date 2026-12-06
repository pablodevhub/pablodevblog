<section class="reading-column">
    <h1><?= escape($page['title']) ?></h1>
    <?php if ($page['articles'] === []): ?>
        <p>Non ci sono ancora articoli.</p>
    <?php else: ?>
        <ul class="article-list">
            <?php foreach ($page['articles'] as $article): ?>
                <li>
                    <article class="has-featured-image">
                        <?php require __DIR__ . '/featured-image.php'; ?>
                        <div>
                            <h2><a href="<?= $link(articlePath($article['slug'])) ?>"><?= escape($article['title']) ?></a></h2>
                            <time datetime="<?= escape($article['date']) ?>"><?= displayDate($article['date']) ?></time>
                            <p><?= escape($article['description']) ?></p>
                        </div>
                    </article>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if ($page['lastPage'] > 1): ?>
        <nav class="pagination" aria-label="Pagine del blog">
            <ul>
                <?php foreach (paginationNumbers($page['number'], $page['lastPage']) as $number): ?>
                    <li>
                        <?php if ($number === $page['number']): ?>
                            <span aria-current="page" aria-label="Pagina <?= $number ?>"><?= $number ?></span>
                        <?php else: ?>
                            <a href="<?= $link(blogPath($number)) ?>" aria-label="Pagina <?= $number ?>"><?= $number ?></a>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    <?php endif; ?>
</section>
