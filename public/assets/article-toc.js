(() => {
    const sidebar = document.querySelector('.article-sticky-toc');
    const article = sidebar.closest('article');
    const inlineToc = article.querySelector('nav[aria-labelledby="article-toc"]');
    const body = article.querySelector('.article-body');
    let section = null;
    const entries = Array.from(sidebar.querySelectorAll('li'), (item) => {
        const link = item.querySelector('a');
        const heading = document.getElementById(decodeURIComponent(link.hash.slice(1)));
        const isSubheading = item.classList.contains('toc-subheading');
        if (!isSubheading) {
            section = heading;
        }
        return { item, link, heading, section, isSubheading };
    });

    let current = null;
    let frame = null;

    function update() {
        frame = null;
        const tocEnd = (inlineToc ?? body).getBoundingClientRect().bottom;
        const articleEnd = article.getBoundingClientRect().bottom;
        sidebar.hidden = (tocEnd > 0 || articleEnd <= 0) && !sidebar.contains(document.activeElement);
        if (sidebar.hidden || sidebar.getClientRects().length === 0) {
            return;
        }

        const readingLine = Math.min(64, window.innerHeight * 0.15);
        let next = entries[0];
        for (const entry of entries) {
            if (entry.heading.getBoundingClientRect().top > readingLine) {
                break;
            }
            next = entry;
        }

        if (next === current) {
            return;
        }
        current?.link.removeAttribute('aria-current');
        current = next;
        current.link.setAttribute('aria-current', 'location');
        for (const entry of entries) {
            entry.item.hidden = entry.isSubheading && entry.section !== current.section;
        }

        const panel = sidebar.getBoundingClientRect();
        const active = current.link.getBoundingClientRect();
        if (active.top < panel.top || active.bottom > panel.bottom) {
            sidebar.scrollTop += active.top - panel.top - sidebar.clientHeight / 3;
        }
    }

    function scheduleUpdate() {
        frame ??= requestAnimationFrame(update);
    }

    window.addEventListener('scroll', scheduleUpdate, { passive: true });
    window.addEventListener('resize', scheduleUpdate);
    window.addEventListener('pageshow', scheduleUpdate);
    sidebar.addEventListener('focusout', scheduleUpdate);
    new ResizeObserver(scheduleUpdate).observe(article);
    scheduleUpdate();
})();
