<div class="project-media project-media-<?= escape($project['media']) ?>">
    <?php if (isset($project['image'])): ?>
        <img src="<?= $assetLink(contentAsset($project, $project['image'])) ?>" alt="<?= escape($project['imageAlt']) ?>"<?= $page['view'] === 'listing' ? ' loading="lazy"' : '' ?>>
    <?php else: ?>
        <span class="icon icon-window" aria-hidden="true"></span>
    <?php endif; ?>
</div>
