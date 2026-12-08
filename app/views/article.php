<?php $article = $page['article']; ?>
<article class="reading-column">
    <a class="back-link" href="<?= $link(blogPath()) ?>"><span class="icon icon-arrow-left" aria-hidden="true"></span> Torna al blog</a>
    <header class="article-header">
        <h1><?= escape($page['title']) ?></h1>
        <time datetime="<?= escape($article['date']) ?>"><?= displayDate($article['date']) ?></time>
    </header>
    <?php require __DIR__ . '/featured-image.php'; ?>
    <?php if ($markup['outline'] !== []): ?>
        <nav class="table-of-contents" aria-labelledby="article-toc">
            <p id="article-toc">In questo articolo</p>
            <ul>
                <?php foreach ($markup['outline'] as $heading): ?>
                    <li<?= $heading['level'] === 3 ? ' class="toc-subheading"' : '' ?>>
                        <a href="#<?= rawurlencode($heading['id']) ?>"><?= escape($heading['text']) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    <?php endif; ?>
    <div class="article-body">
        <?= $markup['html'] ?>
    </div>
    <?php if ($markup['hasImageViewer']): ?>
        <?php require __DIR__ . '/image-viewer.php'; ?>
    <?php endif; ?>
</article>
