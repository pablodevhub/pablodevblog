(() => {
    const demo = document.getElementById('ordine-demo');
    const field = name => demo.querySelector('#ord-' + name);
    const entries = new Map();
    const update = message => {
        const paid = entries.get('P1') ?? 0;
        const refund = entries.get('R1') ?? 0;
        field('count').textContent = paid ? '1' : '0';
        field('paid').textContent = paid + ' €';
        field('refund').textContent = refund + ' €';
        field('net').textContent = (paid - refund) + ' €';
        field('pay').disabled = !!paid;
        field('repeat').disabled = !paid;
        field('return').disabled = !paid || !!refund;
        field('status').textContent = message + ' Incasso netto ' + (paid - refund) + ' €.';
    };

    function record(id, amount, message) {
        if (entries.has(id)) {
            update('Pagamento P1 già registrato. Nessun nuovo ordine.');
            return;
        }
        entries.set(id, amount);
        update(message);
    }

    function payment() {
        record('P1', 120, 'Pagamento P1 ricevuto. Creato un ordine.');
        field('repeat').focus();
    }

    field('pay').onclick = payment;
    field('repeat').onclick = payment;
    field('return').onclick = () => {
        record('R1', 30, 'Rimborso R1 registrato sullo stesso ordine.');
        field('reset').focus();
    };
    field('reset').onclick = () => {
        entries.clear();
        update('In attesa del pagamento.');
        field('pay').focus();
    };
    demo.hidden = false;
})();
