<?php foreach ($menu as $target => $label): ?>
    <a href="<?= $link($target) ?>"<?= $path === $target ? ' aria-current="page"' : (str_starts_with($path, $target) ? ' aria-current="location"' : '') ?>><?= escape($label) ?></a>
<?php endforeach; ?>
