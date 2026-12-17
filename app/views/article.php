<?php
$article = $page['entry'];
$project = $article['category'] === 'project';
$parent = $project ? 'progetti' : $page['section'];
$inlineOutline = $config['tocIncludesH3']
    ? $markup['outline']
    : array_filter($markup['outline'], static fn(array $heading): bool => $heading['level'] === 2);
?>
<article class="reading-column">
    <a class="back-link" href="<?= $link(sectionPath($parent)) ?>">
        <span class="icon icon-arrow-left" aria-hidden="true"></span>
        <?= match ($parent) {
            'progetti' => 'Torna ai progetti',
            'blog-tecnico' => 'Torna agli articoli tecnici',
            default => 'Torna al blog',
        } ?>
    </a>
    <header class="article-header">
        <h1><?= escape($page['title']) ?></h1>
        <time datetime="<?= escape($article['date']) ?>"><?= displayDate($article['date']) ?></time>
    </header>
    <?php require __DIR__ . '/featured-image.php'; ?>
    <?php if ($inlineOutline !== []): ?>
        <nav class="table-of-contents" aria-labelledby="article-toc">
            <p id="article-toc">In questo articolo</p>
            <ul>
                <?php foreach ($inlineOutline as $heading): ?>
                    <li<?= $heading['level'] === 3 ? ' class="toc-subheading"' : '' ?>>
                        <a href="#<?= rawurlencode($heading['id']) ?>"><?= escape($heading['text']) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    <?php endif; ?>
    <?php if ($hasStickyToc): ?>
        <nav class="table-of-contents article-sticky-toc" aria-labelledby="article-sticky-toc" hidden>
            <p id="article-sticky-toc">In questo articolo</p>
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
    <?php require __DIR__ . '/related.php'; ?>
    <?php if ($project && $config['email'] !== ''): ?>
        <section class="service-call">
            <h2>Parliamo del tuo progetto</h2>
            <p>Se ti serve una soluzione simile, raccontami come lavori oggi e cosa vorresti semplificare.</p>
            <?php require __DIR__ . '/call-button.php'; ?>
        </section>
    <?php endif; ?>
</article>
