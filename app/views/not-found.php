<section class="reading-column">
    <h1><?= escape($page['title']) ?></h1>
    <p>La pagina che cercavi potrebbe essere stata spostata o rimossa.</p>
    <a class="button" href="<?= $link('/') ?>"><span class="icon icon-arrow-left" aria-hidden="true"></span> Vai alla Home</a>
    <a class="button" href="<?= $link(sectionPath('blog')) ?>">Sfoglia il blog</a>
</section>
