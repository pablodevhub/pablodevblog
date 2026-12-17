(() => {
    const demo = document.getElementById('richiesta');
    const field = id => document.getElementById('rq-' + id);
    const value = id => field(id).value.trim();
    const date = id => field(id).valueAsDate?.toLocaleDateString('it-IT', {timeZone: 'UTC'});
    const controls = demo.querySelectorAll('input, select, textarea');
    const defaults = Array.from(controls, control => control.value);

    function preview() {
        const delivery = value('mode') === 'Consegna';
        field('place').hidden = !delivery;
        const contact = [value('name'), value('email')].filter(Boolean).join(' · ');
        field('first').textContent = [contact, value('free') || 'Messaggio vuoto'].filter(Boolean).join('\n');
        const quantity = field('qty');
        const from = date('start');
        const to = date('end');
        const lines = [
            contact,
            value('bike') + ' × ' + (quantity.validity.valid && value('qty') ? value('qty') : 'indica una quantità intera positiva'),
            !from || !to ? 'Completa il periodo di noleggio.' :
                field('start').valueAsNumber > field('end').valueAsNumber ? 'La data finale precede quella iniziale.' :
                from === to ? 'Il ' + from : 'Dal ' + from + ' al ' + to,
            delivery ? 'Consegna a ' + (value('town') || '[indica il comune]') : value('mode'),
            value('notes')
        ];
        field('second').textContent = lines.filter(Boolean).join('\n');
    }

    demo.addEventListener('input', preview);
    field('reset').addEventListener('click', () => {
        controls.forEach((control, index) => { control.value = defaults[index]; });
        preview();
        field('name').focus();
    });
    preview();
    demo.hidden = false;
})();
