<?php if (!empty($page['related'])): ?>
    <section>
        <h2>Approfondimenti</h2>
        <ul>
            <?php foreach ($page['related'] as $target => $label): ?>
                <li><a href="<?= $link($target) ?>"><?= escape($label) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>
