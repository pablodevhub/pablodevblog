<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="dark">
    <title><?= escape($seo['title']) ?></title>
    <?php if ($seo['description'] !== ''): ?>
        <meta name="description" content="<?= escape($seo['description']) ?>">
    <?php endif; ?>
    <?php if ($seo['noindex']): ?>
        <meta name="robots" content="noindex">
    <?php endif; ?>
    <?php if ($seo['canonical'] !== null): ?>
        <link rel="canonical" href="<?= escape($seo['canonical']) ?>">
    <?php endif; ?>
    <?php foreach ($seo['openGraph'] as $property => $value): ?>
        <meta property="<?= escape($property) ?>" content="<?= escape($value) ?>">
    <?php endforeach; ?>
    <link rel="icon" type="image/webp" href="<?= $link('assets/logo.webp') ?>">
    <link rel="stylesheet" href="<?= $link('assets/icons/icons.css?v=' . filemtime(dirname(__DIR__, 2) . '/public/assets/icons/icons.css')) ?>">
    <link rel="stylesheet" href="<?= $link('assets/site.css?v=' . filemtime(dirname(__DIR__, 2) . '/public/assets/site.css')) ?>">
    <?php if ($page['view'] === 'article'): ?>
        <script src="<?= $link('assets/copy-code.js') ?>" defer></script>
    <?php endif; ?>
    <?php if ($hasStickyToc): ?>
        <script src="<?= $link('assets/article-toc.js') ?>" defer></script>
    <?php endif; ?>
    <?php if ($markup['hasImageViewer'] ?? false): ?>
        <script src="<?= $link('assets/article-images.js') ?>" defer></script>
    <?php endif; ?>
</head>
<body>
    <a class="skip-link" href="#main-content">Vai al contenuto</a>
    <header class="site-header">
        <div class="shell header-inner">
            <a class="brand" href="<?= $link('/') ?>"<?= $page['view'] === 'home' ? ' aria-current="page"' : '' ?>>
                <img src="<?= $link('assets/logo.webp') ?>" width="32" height="32" alt="">
                <?= escape($config['name']) ?>
            </a>
            <nav aria-label="Menu principale">
                <a href="<?= $link('/servizi/') ?>"<?= $path === '/servizi/' ? ' aria-current="page"' : '' ?>>Servizi</a>    
                <a href="<?= $link('/chi-sono/') ?>"<?= $path === '/chi-sono/' ? ' aria-current="page"' : '' ?>>Chi sono</a>
                <a href="<?= $link(blogPath()) ?>"<?= $path === blogPath() ? ' aria-current="page"' : '' ?>>Blog</a>
                <a href="<?= $link('/progetti/') ?>"<?= $page['view'] === 'projects' ? ' aria-current="page"' : '' ?>>Progetti</a>
                <a <?php if ($config['externalLinks']['youtubeResources'] !== ''): ?>
                    href="<?= escape($config['externalLinks']['youtubeResources']) ?>" target="_blank" rel="noopener noreferrer"
                <?php else: ?>
                    role="link" aria-disabled="true"
                <?php endif; ?>>
                    <span class="icon icon-youtube" aria-hidden="true"></span> Risorse
                </a>
            </nav>
        </div>
    </header>
    <main id="main-content" class="shell main-content">
        <?php require __DIR__ . '/' . $page['view'] . '.php'; ?>
    </main>
    <footer class="site-footer">
        <div class="shell footer-inner">&copy; <?= $year ?> <?= escape($config['name']) ?>. Tutti i diritti riservati.</div>
    </footer>
</body>
</html>
