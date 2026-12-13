<footer class="site-footer">
    <div class="shell footer-inner">
        <div class="footer-columns">
            <div class="footer-profile">
                <a class="brand" href="<?= $link('/') ?>">
                    <img src="<?= $assetLink('logo.webp') ?>" width="40" height="40" alt="">
                    <?= escape($config['name']) ?>
                </a>
                <p>Realizzo siti web, applicazioni su misura e integrazioni AI per professionisti e piccole imprese.</p>
                <?php if ($config['email'] !== '' || $config['youtube'] !== ''): ?>
                    <ul class="footer-contact" aria-label="Contatti">
                        <?php if ($config['email'] !== ''): ?>
                            <li>
                                <a href="mailto:<?= escape(str_replace('%40', '@', rawurlencode($config['email']))) ?>">
                                    <span class="icon icon-envelope" aria-hidden="true"></span>
                                    <?= escape($config['email']) ?>
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php if ($config['youtube'] !== ''): ?>
                            <li>
                                <a href="<?= escape($config['youtube']) ?>" target="_blank" rel="noopener noreferrer">
                                    <span class="icon icon-youtube" aria-hidden="true"></span> YouTube
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                <?php endif; ?>
            </div>
            <div class="footer-navigation">
                <nav aria-labelledby="footer-main">
                    <h2 id="footer-main">Esplora il sito</h2>
                    <?php $menu = $menus['main']; require __DIR__ . '/menu-links.php'; ?>
                </nav>
                <nav class="footer-technical" aria-labelledby="footer-technical">
                    <h2 id="footer-technical">Per sviluppatori</h2>
                    <?php $menu = $menus['technical']; require __DIR__ . '/menu-links.php'; ?>
                </nav>
            </div>
        </div>
        <p class="footer-copyright">&copy; <?= $year ?> <?= escape($config['name']) ?>. Tutti i diritti riservati.</p>
    </div>
</footer>
