<section class="<?= $page['type'] === 'blog' ? 'reading-column' : 'projects-page' ?>">
    <h1><?= escape($page['title']) ?></h1>
    <?php if ($page['number'] === 1): ?>
        <p class="listing-intro"><?= escape($page['description']) ?></p>
    <?php endif; ?>
    <?php if ($page['items'] === []): ?>
        <p><?= $page['section'] === 'progetti'
            ? 'Non ci sono ancora progetti.'
            : 'Non ci sono ancora articoli.' ?></p>
    <?php else: ?>
        <?php require __DIR__ . '/' . $page['type'] . '.php'; ?>
    <?php endif; ?>
    <?php if ($page['lastPage'] > 1): ?>
        <nav class="pagination" aria-label="Pagine · <?= escape(SECTIONS[$page['section']]['title']) ?>">
            <ul>
                <?php foreach (paginationNumbers($page['number'], $page['lastPage']) as $number): ?>
                    <li>
                        <a href="<?= $link(sectionPath($page['section'], $number)) ?>"
                            aria-label="Pagina <?= $number ?>"<?= $number === $page['number'] ? ' aria-current="page"' : '' ?>><?= $number ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    <?php endif; ?>
</section>
