for (const code of document.querySelectorAll('.article-body pre > code')) {
    const pre = code.parentElement;
    const block = document.createElement('div');
    const toolbar = document.createElement('div');
    const status = document.createElement('span');
    const button = document.createElement('button');

    block.className = 'code-block';
    toolbar.className = 'copy-toolbar';
    status.className = 'copy-status';
    status.setAttribute('role', 'status');
    button.className = 'copy-button';
    button.type = 'button';
    button.textContent = 'Copia codice';
    pre.tabIndex = 0;
    pre.before(block);
    toolbar.append(status, button);
    block.append(toolbar, pre);

    let statusTimer;
    button.addEventListener('click', async () => {
        let copied = false;
        try {
            if (navigator.clipboard?.writeText) {
                await navigator.clipboard.writeText(code.textContent);
                copied = true;
            } else {
                // The WAMP preview uses plain HTTP, where the async clipboard can be unavailable.
                const field = document.createElement('textarea');
                field.value = code.textContent;
                field.readOnly = true;
                field.style.position = 'fixed';
                field.style.opacity = '0';
                try {
                    document.body.append(field);
                    field.select();
                    copied = document.execCommand('copy');
                } finally {
                    field.remove();
                    button.focus({ preventScroll: true });
                }
            }
        } catch {
            copied = false;
        }

        clearTimeout(statusTimer);
        status.textContent = copied ? 'Codice copiato' : 'Copia non riuscita. Seleziona il codice per copiarlo.';
        statusTimer = setTimeout(() => { status.textContent = ''; }, 4000);
    });
}
