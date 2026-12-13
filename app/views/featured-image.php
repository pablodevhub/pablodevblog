<img class="featured-image"
    src="<?= $assetLink($article['featuredImage']['file']) ?>"
    alt="<?= escape($article['featuredImage']['alt'] ?? '') ?>"<?= $page['view'] === 'listing' ? ' loading="lazy"' : '' ?>>
