(function () {
    const root = document.documentElement;
    const desktop = window.matchMedia('(min-width: 992px)');
    const $$ = (selector, scope = document) => Array.from(scope.querySelectorAll(selector));
    const money = (value) => '৳' + Number(value).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    /* Shell */

    $$('[data-sidebar-toggle]').forEach((el) => el.addEventListener('click', () => {
        if (desktop.matches) {
            localStorage.setItem('sidebar-hidden', root.classList.toggle('sidebar-hidden') ? '1' : '');
        } else {
            root.classList.toggle('sidebar-open');
        }
    }));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') root.classList.remove('sidebar-open');
    });

    $$('[data-theme-toggle]').forEach((el) => el.addEventListener('click', () => {
        const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        root.setAttribute('data-bs-theme', next);
        localStorage.setItem('theme', next);
    }));

    $$('.toast').forEach((el) => bootstrap.Toast.getOrCreateInstance(el).show());

    $$('[data-datatable]').forEach((el) => new DataTable(el, {
        order: [],
        scrollX: true,
        pageLength: 25,
        // Paging only when there is a second page
        paging: el.tBodies[0].rows.length > 25,
        info: el.tBodies[0].rows.length > 25,
        layout: { topStart: el.tBodies[0].rows.length > 25 ? 'pageLength' : null },
        language: { search: '', searchPlaceholder: 'Search', emptyTable: 'Nothing here yet' },
    }));

    /* Forms */

    // Ask first, then submit
    const confirmModal = document.getElementById('confirm-modal');
    let waiting = null;
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (form.dataset.confirm && waiting !== form) {
            e.preventDefault();
            waiting = form;
            const yes = document.getElementById('confirm-yes');
            document.getElementById('confirm-message').textContent = form.dataset.confirm;
            yes.textContent = form.dataset.confirmLabel;
            yes.className = 'btn btn-' + (form.dataset.confirmTone || 'primary');
            bootstrap.Modal.getOrCreateInstance(confirmModal).show();
            return;
        }
        // A double click must not save twice. Runs after the clicked button's value is collected.
        if (form.method === 'post') {
            setTimeout(() => $$('[type=submit]', form).forEach((button) => { button.disabled = true; }));
        }
    });
    if (confirmModal) {
        document.getElementById('confirm-yes').addEventListener('click', () => waiting.requestSubmit());
        confirmModal.addEventListener('hidden.bs.modal', () => { waiting = null; });
    }
    // Coming back with the browser's back button restores the page with its buttons still disabled
    window.addEventListener('pageshow', (e) => { if (e.persisted) location.reload(); });

    // Location select that fills a store select
    $$('[data-stores-for]').forEach((select) => select.addEventListener('change', async () => {
        const target = document.getElementById(select.dataset.storesFor);
        target.length = 1;
        target.value = '';
        if (!select.value) return;
        const wanted = select.value;
        const response = await fetch(select.dataset.storesUrl + '/' + wanted, { headers: { Accept: 'application/json' } });
        if (!response.ok || select.value !== wanted) return;
        (await response.json()).forEach((store) => target.add(new Option(store.name, store.id)));
    }));

    $$('[data-default-now]').forEach((input) => {
        if (input.value) return;
        const now = new Date();
        now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
        input.value = now.toISOString().slice(0, 16);
    });

    // Batch selection with a running total
    $$('[data-batch-form]').forEach((form) => {
        const all = form.querySelector('[data-check-all]');
        const boxes = $$('[name="transID[]"]', form);
        if (!all) return;
        const update = () => {
            const checked = boxes.filter((box) => box.checked);
            all.checked = checked.length === boxes.length;
            all.indeterminate = checked.length > 0 && !all.checked;
            form.querySelector('[data-selected-count]').textContent = checked.length;
            form.querySelector('[data-selected-total]').textContent = money(checked.reduce((sum, box) => sum + Number(box.dataset.amount), 0));
            form.querySelector('[type=submit]').disabled = checked.length === 0;
        };
        all.addEventListener('change', () => { boxes.forEach((box) => { box.checked = all.checked; }); update(); });
        boxes.forEach((box) => box.addEventListener('change', update));
        update();
    });

    // Transaction details
    const details = document.getElementById('transaction-modal');
    $$('[data-transaction]').forEach((button) => button.addEventListener('click', async () => {
        const fields = $$('[data-field]', details);
        fields.forEach((el) => { el.textContent = 'Loading…'; });
        bootstrap.Modal.getOrCreateInstance(details).show();
        try {
            const response = await fetch(button.dataset.transaction, { headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error(response.status);
            const data = await response.json();
            fields.forEach((el) => { el.textContent = data[el.dataset.field] || 'n/a'; });
            $$('[data-field-href]', details).forEach((el) => { el.href = data[el.dataset.fieldHref]; });
        } catch (error) {
            fields.forEach((el) => { el.textContent = 'Could not load'; });
        }
    }));

    window.saleForm = function (form, cards) {
        const number = form.elements.customer_number;
        const name = form.elements.customerName;
        const address = form.elements.customerAddress;
        const list = document.getElementById('customer-suggestions');
        let timer;
        let picked = null;

        const release = () => {
            if (!picked) return;
            picked = null;
            [name, address].forEach((input) => { input.value = ''; input.readOnly = false; });
        };
        const pick = (customer) => {
            picked = customer;
            number.value = customer.mobile;
            name.value = customer.name;
            address.value = customer.address;
            [name, address].forEach((input) => { input.readOnly = true; });
            list.hidden = true;
        };

        number.addEventListener('input', () => {
            release();
            clearTimeout(timer);
            list.hidden = true;
            const typed = number.value;
            if (typed.replace(/\D/g, '').length < 3) return;
            timer = setTimeout(async () => {
                const response = await fetch(number.dataset.searchUrl + '?mobile=' + encodeURIComponent(typed), { headers: { Accept: 'application/json' } });
                if (!response.ok || number.value !== typed) return;
                const customers = await response.json();
                const exact = customers.find((customer) => customer.mobile === typed);
                if (exact) return pick(exact);
                list.replaceChildren(...customers.map((customer) => {
                    const button = document.createElement('button');
                    const who = document.createElement('span');
                    button.type = 'button';
                    who.textContent = customer.name;
                    button.append(customer.mobile, who);
                    button.addEventListener('click', () => pick(customer));
                    return button;
                }));
                list.hidden = customers.length === 0;
            }, 200);
        });
        document.addEventListener('click', (e) => { if (!list.contains(e.target)) list.hidden = true; });

        const show = (key, text) => { form.querySelector('[data-sum="' + key + '"]').textContent = text; };
        const total = () => {
            const amount = Number(form.elements.receiveable_payment.value) || 0;
            const card = cards[form.elements.cardType.value];
            const charge = card && card.customer ? amount * card.charge / 100 : 0;
            show('amount', money(amount));
            show('rate', card ? '(' + card.charge + '%)' : '');
            show('charge', money(charge));
            show('customer', money(amount + charge));
            show('note', !card ? 'Select a card to see who carries the charge.'
                : card.customer ? 'The customer carries the card charge.'
                    : 'The shop carries the charge: ' + money(amount * card.charge / 100) + ' is taken off its payout.');
        };
        form.elements.receiveable_payment.addEventListener('input', total);
        form.elements.cardType.addEventListener('change', total);
        total();
    };

    /* Dashboard chart: one line with a crosshair */

    window.salesChart = function (box, data) {
        const ns = 'http://www.w3.org/2000/svg';
        const el = (tag, attrs, parent, text) => {
            const node = document.createElementNS(ns, tag);
            Object.entries(attrs).forEach(([key, value]) => node.setAttribute(key, value));
            if (text !== undefined) node.textContent = text;
            parent.append(node);
            return node;
        };
        const compact = new Intl.NumberFormat('en-US', { notation: 'compact', maximumFractionDigits: 1 });
        const highest = Math.max(...data.map((d) => d.total));
        // Four steps of 1, 2, 2.5 or 5 times a power of ten
        const raw = (highest || 1000) / 4;
        const power = Math.pow(10, Math.floor(Math.log10(raw)));
        const step = [1, 2, 2.5, 5, 10].map((n) => n * power).find((n) => n >= raw);
        const top = step * 4;

        const draw = () => {
            const width = box.clientWidth;
            const height = box.clientHeight;
            if (!width) return;
            const pad = { top: 10, right: 14, bottom: 26, left: 46 };
            const x = (i) => pad.left + (width - pad.left - pad.right) * (data.length > 1 ? i / (data.length - 1) : 0);
            const y = (value) => height - pad.bottom - (height - pad.top - pad.bottom) * value / top;
            box.replaceChildren();
            const svg = el('svg', { viewBox: `0 0 ${width} ${height}`, 'aria-hidden': 'true' }, box);

            for (let i = 0; i <= 4; i++) {
                el('line', { class: 'grid', x1: pad.left, x2: width - pad.right, y1: y(step * i), y2: y(step * i) }, svg);
                el('text', { x: pad.left - 8, y: y(step * i) + 4, 'text-anchor': 'end' }, svg, compact.format(step * i));
            }
            const labels = Math.min(data.length, Math.max(2, Math.floor(width / 110)));
            for (let i = 0; i < labels; i++) {
                const index = Math.round(i * (data.length - 1) / (labels - 1));
                el('text', { x: x(index), y: height - 6, 'text-anchor': i === 0 ? 'start' : i === labels - 1 ? 'end' : 'middle' }, svg, data[index].date.slice(0, 6));
            }

            const points = data.map((d, i) => x(i).toFixed(1) + ',' + y(d.total).toFixed(1));
            el('path', { class: 'area', d: `M${x(0)},${y(0)}L${points.join('L')}L${x(data.length - 1)},${y(0)}Z` }, svg);
            el('path', { class: 'line', d: 'M' + points.join('L') }, svg);

            const cross = el('line', { class: 'cross', y1: pad.top, y2: y(0), visibility: 'hidden' }, svg);
            const dot = el('circle', { class: 'dot', r: 5, visibility: 'hidden' }, svg);
            const tip = document.createElement('div');
            tip.className = 'chart-tip';
            tip.hidden = true;
            box.append(tip);

            svg.addEventListener('pointermove', (e) => {
                const at = (e.clientX - svg.getBoundingClientRect().left - pad.left) / (width - pad.left - pad.right);
                const i = Math.min(data.length - 1, Math.max(0, Math.round(at * (data.length - 1))));
                cross.setAttribute('x1', x(i));
                cross.setAttribute('x2', x(i));
                dot.setAttribute('cx', x(i));
                dot.setAttribute('cy', y(data[i].total));
                const value = document.createElement('strong');
                const note = document.createElement('span');
                value.textContent = money(data[i].total);
                note.textContent = data[i].date + ', ' + data[i].sales + (data[i].sales === 1 ? ' sale' : ' sales');
                tip.replaceChildren(value, note);
                [cross, dot].forEach((node) => node.setAttribute('visibility', 'visible'));
                tip.hidden = false;
                const left = x(i) + 14;
                tip.style.left = (left + tip.offsetWidth > width ? x(i) - tip.offsetWidth - 14 : left) + 'px';
            });
            svg.addEventListener('pointerleave', () => {
                [cross, dot].forEach((node) => node.setAttribute('visibility', 'hidden'));
                tip.hidden = true;
            });
        };
        new ResizeObserver(draw).observe(box);

        const toggle = document.querySelector('[data-chart-table]');
        const table = document.getElementById(toggle.getAttribute('aria-controls'));
        toggle.addEventListener('click', () => {
            table.hidden = !table.hidden;
            box.hidden = !table.hidden;
            toggle.textContent = table.hidden ? 'Show table' : 'Show chart';
            toggle.setAttribute('aria-expanded', String(!table.hidden));
        });
    };
})();
