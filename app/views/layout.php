<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="dark">
    <title><?= escape($page['title']) ?> | <?= escape($config['name']) ?></title>
    <?php if ($page['description'] !== ''): ?>
        <meta name="description" content="<?= escape($page['description']) ?>">
    <?php endif; ?>
    <?php if ($canonical !== ''): ?>
        <link rel="canonical" href="<?= escape($canonical) ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="<?= $link('assets/site.css') ?>">
    <?php if ($page['view'] === 'article'): ?>
        <script src="<?= $link('assets/copy-code.js') ?>" defer></script>
    <?php endif; ?>
</head>
<body>
    <a class="skip-link" href="#main-content">Vai al contenuto</a>
    <header class="site-header">
        <div class="shell header-inner">
            <a class="brand" href="<?= $link('/') ?>"><span aria-hidden="true">&lt;/&gt;</span> <?= escape($config['name']) ?></a>
            <nav aria-label="Menu principale">
                <a href="<?= $link('/') ?>"<?= $page['view'] === 'home' ? ' aria-current="page"' : '' ?>>Home</a>
                <a href="<?= $link(blogPath()) ?>"<?= $path === blogPath() ? ' aria-current="page"' : '' ?>>Blog</a>
            </nav>
        </div>
    </header>
    <main id="main-content" class="shell main-content">
        <?php require __DIR__ . '/' . $page['view'] . '.php'; ?>
    </main>
    <footer class="site-footer">
        <div class="shell footer-inner">&copy; <?= $year ?> <?= escape($config['author']) ?>. Tutti i diritti riservati.</div>
    </footer>
</body>
</html>
