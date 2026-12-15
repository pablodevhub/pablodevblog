(() => {
    'use strict';
    const root = document.getElementById('avvisi');
    const get = id => document.getElementById('av-' + id);
    const due = get('due'), renewal = get('renewal'), person = get('person');
    const first = get('first'), second = get('second'), toggle = get('toggle');
    const status = get('status'), calendar = get('calendar');
    const fields = [due, renewal, first, second, person];
    const defaults = fields.map(field => field.value);
    const day = 86400000;
    const dateFormat = new Intl.DateTimeFormat('it-IT', {
        timeZone: 'UTC', day: 'numeric', month: 'long', year: 'numeric'
    });
    const date = ms => dateFormat.format(ms);
    let renewed = false;
    let customRenewal = false;

    function element(tag, text) {
        const node = document.createElement(tag);
        node.textContent = text;
        return node;
    }

    function validate() {
        if (!due.validity.valid) return [due, 'Inserisci una data di scadenza valida.'];
        if (!first.validity.valid) return [first, 'Primo avviso: indica da 1 a 365 giorni interi.'];
        if (!second.validity.valid) return [second, 'Secondo avviso: indica da 1 a 364 giorni interi.'];
        if (first.valueAsNumber <= second.valueAsNumber) {
            return [second, 'Il secondo avviso deve essere più vicino alla scadenza rispetto al primo.'];
        }
        if (renewed && !renewal.validity.valid) return [renewal, 'Inserisci una data di rinnovo valida.'];
    }

    function render() {
        const open = Array.from(calendar.children, item => item.open);
        calendar.replaceChildren();
        toggle.textContent = renewed ? 'Annulla simulazione rinnovo' : 'Simula il rinnovo';
        fields.forEach(field => field.removeAttribute('aria-invalid'));
        const error = validate();
        status.toggleAttribute('data-error', Boolean(error));
        if (error) {
            error[0].setAttribute('aria-invalid', 'true');
            status.textContent = error[1];
            return;
        }

        // I campi date usano la mezzanotte UTC. Evitiamo lo slittamento dovuto all'ora legale.
        const end = due.valueAsNumber;
        const offsets = [-first.valueAsNumber, -second.valueAsNumber, 0, 7];
        const titles = ['Primo avviso', 'Secondo avviso', 'Scadenza', 'Sollecito'];
        let sent = 0;
        offsets.forEach((offset, index) => {
            const when = end + offset * day;
            const cancelled = renewed && when >= renewal.valueAsNumber;
            if (!cancelled) sent++;
            const state = cancelled ? 'Annullato' : renewed ? 'Invio simulato' : 'In programma';
            const item = document.createElement('details');
            item.open = Boolean(open[index]);
            item.toggleAttribute('data-cancelled', cancelled);
            const summary = element('summary', date(when) + ' · ' + titles[index]);
            summary.append(element('span', state + (cancelled ? ' · Vedi motivo' : ' · Leggi email')));
            item.append(summary);
            if (cancelled) {
                item.append(element('p', 'Rinnovo già registrato il ' + date(renewal.valueAsNumber) + '. Nessun invio.'));
            } else {
                const timing = offset === 0 ? 'scade oggi' : offset > 0 ? 'è scaduta il ' + date(end)
                    : 'scade il ' + date(end);
                const action = offset < 0 ? 'Verifica a che punto è il rinnovo e registralo appena ricevi conferma.'
                    : 'Controlla se il rinnovo è stato completato e aggiorna il registro.';
                item.append(element('p', 'A: ' + person.selectedOptions[0].textContent),
                    element('p', 'Oggetto: Polizza Furgone 2 · ' + titles[index]),
                    element('p', 'Ciao ' + person.value + ', la polizza del Furgone 2 ' + timing + '. ' + action));
            }
            calendar.append(item);
        });
        status.textContent = renewed
            ? 'Rinnovo del ' + date(renewal.valueAsNumber) + ' · Invii simulati: ' + sent + ' · Annullati: ' + (4 - sent)
            : '4 avvisi previsti per ' + person.value + ' senza rinnovo';
    }

    fields.forEach(field => field.addEventListener('input', () => {
        if (field === renewal) customRenewal = true;
        if (field === due && due.validity.valid && !customRenewal) {
            renewal.valueAsNumber = due.valueAsNumber - 10 * day;
        }
        render();
    }));
    toggle.addEventListener('click', () => {
        renewed = !renewed;
        render();
    });
    get('reset').addEventListener('click', () => {
        fields.forEach((field, i) => { field.value = defaults[i]; });
        customRenewal = renewed = false;
        calendar.replaceChildren();
        render();
    });
    render();
    root.hidden = false;
})();
