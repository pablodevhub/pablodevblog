<img class="featured-image"
    src="<?= $link('assets/' . $article['featuredImage']['file']) ?>"
    alt="<?= escape($article['featuredImage']['alt'] ?? '') ?>"<?= $page['view'] === 'blog' ? ' loading="lazy"' : '' ?>>
