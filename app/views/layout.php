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
    <?php if ($schema = structuredData($page, $config, $seo)): ?>
        <script type="application/ld+json"><?= json_encode($schema, JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
    <?php endif; ?>
    <link rel="icon" type="image/webp" href="<?= $assetLink('logo.webp') ?>">
    <link rel="stylesheet" href="<?= $assetLink('icons/icons.css?v=' . filemtime(assetFile('icons/icons.css'))) ?>">
    <link rel="stylesheet" href="<?= $assetLink('site.css?v=' . filemtime(assetFile('site.css'))) ?>">
    <?php if ($page['view'] === 'article'): ?>
        <script src="<?= $assetLink('copy-code.js') ?>" defer></script>
    <?php endif; ?>
    <?php if ($hasStickyToc): ?>
        <script src="<?= $assetLink('article-toc.js') ?>" defer></script>
    <?php endif; ?>
    <?php if ($markup['hasImageViewer'] ?? false): ?>
        <script src="<?= $assetLink('article-images.js') ?>" defer></script>
    <?php endif; ?>
</head>
<body>
    <a class="skip-link" href="#main-content">Vai al contenuto</a>
    <header class="site-header">
        <div class="shell header-inner">
            <a class="brand" href="<?= $link('/') ?>"<?= $page['view'] === 'home' ? ' aria-current="page"' : '' ?>>
                <img src="<?= $assetLink('logo.webp') ?>" width="32" height="32" alt="">
                <?= escape($config['name']) ?>
            </a>
            <nav aria-label="Menu principale">
                <?php $menu = $menus['main']; require __DIR__ . '/menu-links.php'; ?>
            </nav>
        </div>
    </header>
    <main id="main-content" class="shell main-content">
        <?php if (in_array($page['view'], ['tool', 'solution'], true)): ?>
            <?php require __DIR__ . '/resource.php'; ?>
        <?php else: ?>
            <?php require __DIR__ . '/' . $page['view'] . '.php'; ?>
        <?php endif; ?>
    </main>
    <?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
