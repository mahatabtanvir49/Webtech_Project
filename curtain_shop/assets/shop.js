// A normal GET search still works when JavaScript is disabled.
const searchBox = document.querySelector('#search');
if (searchBox) {
    const table = document.querySelector('#results');
    const section = table.dataset.module;
    const keys = Array.from(table.querySelectorAll('th[data-key]'), th => th.dataset.key);
    const count = document.querySelector('#count');
    let timer, pending;
    const statusList = document.getElementById('status-list');
    statusList?.addEventListener('change', () => searchBox.form.requestSubmit());

    function drawRow(row) {
        const tr = document.createElement('tr');
        for (const key of keys) {
            const cell = tr.insertCell();
            if (key === 'status') {
                const tag = document.createElement('span');
                tag.className = 'pill ' + row.status;
                tag.textContent = row.status;
                cell.append(tag);
            } else {
                cell.textContent = (key === 'id' ? '#' : '') + row[key];
            }
        }
        const links = document.createElement('div');
        links.className = 'links';
        const actions = {detail: section === 'queue' ? 'Manage' : 'View'};
        if (section !== 'queue' && (section !== 'orders' || row.status === 'Pending')) {
            actions.form = 'Edit';
            actions.delete = 'Delete';
        }
        for (const [page, text] of Object.entries(actions)) {
            const link = document.createElement('a');
            link.href = '?' + new URLSearchParams({page, module:section, id:row.id});
            link.textContent = text;
            if (page === 'delete') link.className = 'danger';
            links.append(link);
        }
        tr.insertCell().append(links);
        return tr;
    }

    async function search() {
        const request = new AbortController();
        pending = request;
        const params = new URLSearchParams({page:'search', module:section, q:searchBox.value});
        if (statusList) params.set('status', statusList.value);
        try {
            const response = await fetch('?' + params, {signal:request.signal, headers:{Accept:'application/json'}});
            const data = await response.json();
            if (!response.ok) throw new Error(data.error);
            if (request.signal.aborted) return;
            if (statusList) {
                params.set('page', 'desk');
                history.replaceState(null, '', '?' + params);
            }
            table.tBodies[0].replaceChildren(...data.rows.map(drawRow));
            count.textContent = data.count ? data.count + ' records' : 'No matching records.';
        } catch (error) {
            if (error.name !== 'AbortError') {
                count.textContent = 'Search failed. ' + error.message;
            }
        }
    }
    searchBox.addEventListener('input', () => {
        clearTimeout(timer);
        pending?.abort();
        timer = setTimeout(search, 200);
    });
    searchBox.form.addEventListener('submit', event => {
        event.preventDefault();
        clearTimeout(timer);
        pending?.abort();
        search();
    });
}
document.querySelector('#print')?.addEventListener('click', () => window.print());
document.querySelectorAll('.record-form input[type="text"], .record-form textarea').forEach(field => {
    field.addEventListener('input', () => field.setCustomValidity(field.value.trim() ? '' : 'Enter text, not just spaces.'));
});

// Estimate only. The model independently checks the price and stock at save time.
const lineTotal = document.getElementById('line-total');
if (lineTotal) {
    const product = document.getElementById('product_id');
    const quantity = document.getElementById('quantity');
    const money = new Intl.NumberFormat('en-BD',{minimumFractionDigits:2,maximumFractionDigits:2});
    function previewAmount() {
        const amount = Number(product.selectedOptions[0]?.dataset.price);
        lineTotal.hidden = !(amount > 0 && quantity.validity.valid && quantity.valueAsNumber > 0);
        if (!lineTotal.hidden) {
            const coins = Math.round(amount * 100);
            const total = coins * quantity.valueAsNumber / 100;
            lineTotal.textContent = 'Estimated total · Tk ' + money.format(total);
        }
    }
    product.addEventListener('change',previewAmount);
    quantity.addEventListener('input',previewAmount);
    previewAmount();
}
