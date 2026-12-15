<ul class="resource-cards">
    <?php foreach ($cards as $card): ?>
        <li>
            <a href="<?= $link(entryPath($card)) ?>">
                <strong><?= escape($card['title']) ?></strong>
                <span><?= escape($card['description']) ?></span>
                <span class="icon icon-arrow-right" aria-hidden="true"></span>
            </a>
        </li>
    <?php endforeach; ?>
</ul>
