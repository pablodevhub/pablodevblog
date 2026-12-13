<?php if ($config['email'] !== ''): ?>
    <a class="button button-primary" href="mailto:<?= escape($config['email']) ?>?subject=<?= rawurlencode('Richiesta di una call gratuita di 30 minuti - ' . $page['title']) ?>">
        <span class="icon icon-envelope" aria-hidden="true"></span> Call gratuita
    </a>
<?php endif; ?>
