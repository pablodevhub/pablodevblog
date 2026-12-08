{
    const previewLines = 8;
    function iconButton(name, label) {
        const button = document.createElement('button');
        const icon = document.createElement('span');
        button.type = 'button';
        button.className = 'code-icon-button';
        button.setAttribute('aria-label', label);
        button.title = label;
        icon.classList.add('icon', 'icon-' + name);
        icon.setAttribute('aria-hidden', 'true');
        button.append(icon);
        return button;
    }

    function toolbarStatus() {
        const status = document.createElement('span');
        status.className = 'copy-status';
        status.setAttribute('role', 'status');
        return status;
    }

    async function copyText(text, button) {
        try {
            if (navigator.clipboard?.writeText) {
                await navigator.clipboard.writeText(text);
                return true;
            }
        } catch {
            // Fall back when clipboard access is denied.
        }

        const field = document.createElement('textarea');
        field.value = text;
        field.readOnly = true;
        field.className = 'code-copy-field';
        try {
            // Plain HTTP needs a selection, and a modal keeps everything outside it inert.
            (button.closest('dialog[open]') ?? document.body).append(field);
            field.focus({ preventScroll: true });
            field.select();
            return document.execCommand('copy');
        } catch {
            return false;
        } finally {
            field.remove();
            button.focus({ preventScroll: true });
        }
    }

    function bindCopy(button, status, getText) {
        let statusTimer;
        button.addEventListener('click', async () => {
            const copied = await copyText(getText(), button);
            clearTimeout(statusTimer);
            status.textContent = copied ? 'Codice copiato' : 'Copia non riuscita. Seleziona il codice per copiarlo.';
            statusTimer = setTimeout(() => { status.textContent = ''; }, 4000);
        });
    }

    function createCodeViewer() {
        const dialog = document.createElement('dialog');
        dialog.className = 'code-viewer';
        dialog.setAttribute('aria-labelledby', 'code-viewer-title');
        dialog.innerHTML = '<div class="copy-toolbar"><strong id="code-viewer-title">Codice completo</strong></div><pre tabindex="0"><code></code></pre>';
        const toolbar = dialog.querySelector('.copy-toolbar');
        const pre = dialog.querySelector('pre');
        const code = pre.querySelector('code');
        const status = toolbarStatus();
        const copy = iconButton('copy', 'Copia tutto il codice');
        const close = iconButton('x-lg', 'Chiudi codice completo');
        close.autofocus = true;
        toolbar.append(status, copy, close);
        close.addEventListener('click', () => dialog.close());
        bindCopy(copy, status, () => code.textContent);
        document.body.append(dialog);

        return function showCode(text, languageClass) {
            code.textContent = text;
            code.className = languageClass;
            status.textContent = '';
            dialog.showModal();
            pre.scrollTo(0, 0);
        };
    }

    let showCode;
    for (const code of document.querySelectorAll('.article-body pre > code')) {
        const pre = code.parentElement;
        const text = code.textContent;
        const lines = text.replace(/\n$/, '').split('\n');
        const compact = pre.hasAttribute('data-code-preview')
            && lines.length > previewLines
            && typeof HTMLDialogElement !== 'undefined'
            && typeof HTMLDialogElement.prototype.showModal === 'function';
        const block = document.createElement('div');
        const toolbar = document.createElement('div');
        const status = toolbarStatus();
        const button = compact ? iconButton('copy', 'Copia tutto il codice') : document.createElement('button');

        block.className = 'code-block';
        toolbar.className = 'copy-toolbar';
        toolbar.append(status, button);
        if (compact) {
            showCode ??= createCodeViewer();
            const expand = iconButton('arrows-angle-expand', 'Mostra codice completo');
            expand.setAttribute('aria-haspopup', 'dialog');
            expand.addEventListener('click', () => showCode(text, code.className));
            toolbar.append(expand);
            code.textContent = lines.slice(0, previewLines).join('\n');
        } else {
            button.className = 'copy-button';
            button.type = 'button';
            button.textContent = 'Copia codice';
        }

        pre.tabIndex = 0;
        pre.before(block);
        block.append(toolbar, pre);
        bindCopy(button, status, () => text);
    }
}
