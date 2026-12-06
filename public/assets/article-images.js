{
    const body = document.querySelector('.article-body');
    const viewer = document.querySelector('.image-viewer');

    if (viewer && typeof viewer.showModal === 'function') {
        const caption = viewer.querySelector('figcaption');
        const navigation = viewer.querySelector('.image-viewer-navigation');
        const position = navigation.querySelector('[role="status"]');
        const image = new Image();
        image.decoding = 'async';
        caption.before(image);

        const imageLinkSelector = '.article-image a[href], .article-gallery a[href]';
        let links = [];
        let index = 0;

        function showImage() {
            const link = links[index];
            const thumbnail = link.querySelector('img');
            image.alt = thumbnail.alt;
            image.src = link.href;
            caption.textContent = link.closest('figure')?.querySelector('figcaption')?.textContent.trim() ?? '';
            caption.hidden = caption.textContent === '';
            position.textContent = links.length > 1 ? `Immagine ${index + 1} di ${links.length}` : '';
        }

        function step(offset) {
            index = (index + offset + links.length) % links.length;
            showImage();
        }

        body.addEventListener('click', event => {
            if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }
            const link = event.target.closest(imageLinkSelector);
            if (!link?.querySelector('img')) {
                return;
            }

            const gallery = link.closest('.article-gallery');
            links = gallery ? [...gallery.querySelectorAll('a[href]')].filter(item => item.querySelector('img')) : [link];
            index = links.indexOf(link);
            navigation.hidden = links.length < 2;
            showImage();
            viewer.showModal();
            event.preventDefault();
        });

        for (const button of navigation.querySelectorAll('[data-image-step]')) {
            button.addEventListener('click', () => step(Number(button.dataset.imageStep)));
        }
        viewer.addEventListener('keydown', event => {
            if (links.length < 2 || !['ArrowLeft', 'ArrowRight'].includes(event.key)) {
                return;
            }
            event.preventDefault();
            step(event.key === 'ArrowLeft' ? -1 : 1);
        });
    }
}
