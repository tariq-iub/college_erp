(() => {
    const body = document.getElementById('document-type-rows');
    if (!body || typeof Sortable === 'undefined') return;

    const rows = () => Array.from(body.querySelectorAll('tr[data-id]'));
    const ids = () => rows().map(row => Number(row.dataset.id));
    let saved = ids();
    let busy = false;
    const sortable = Sortable.create(body, {
        handle: '.document-order-handle',
        animation: 150,
        onEnd(event) { if (event.oldIndex !== event.newIndex) persist(); },
    });

    function updateButtons() {
        const current = rows();
        current.forEach((row, index) => {
            row.querySelector('[data-move="up"]').disabled = busy || index === 0;
            row.querySelector('[data-move="down"]').disabled = busy || index === current.length - 1;
        });
    }

    async function persist() {
        const ordered = ids();
        busy = true;
        sortable.option('disabled', true);
        updateButtons();
        try {
            const response = await fetch(body.dataset.reorderUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ page: Number(body.dataset.page), ids: ordered, expected_ids: saved }),
            });
            if (!response.ok) throw new Error('Unable to save the order. Refresh the page and try again.');
            const result = await response.json();
            rows().forEach(row => { row.querySelector('[data-order]').textContent = result.orders[row.dataset.id]; });
            saved = ordered;
            if (window.Swal) Swal.fire({ toast: true, position: 'top-end', icon: 'success', titleText: 'Order Saved', showConfirmButton: false, timer: 2000 });
        } catch (error) {
            const byId = new Map(rows().map(row => [Number(row.dataset.id), row]));
            saved.forEach(id => body.appendChild(byId.get(id)));
            if (window.Swal) Swal.fire({ icon: 'error', titleText: 'Unable to Save Order', text: error.message });
        } finally {
            busy = false;
            sortable.option('disabled', false);
            updateButtons();
        }
    }

    body.addEventListener('click', event => {
        const button = event.target.closest('[data-move]');
        if (!button || busy) return;
        const row = button.closest('tr');
        if (button.dataset.move === 'up' && row.previousElementSibling) body.insertBefore(row, row.previousElementSibling);
        else if (button.dataset.move === 'down' && row.nextElementSibling) body.insertBefore(row.nextElementSibling, row);
        else return;
        persist();
    });
    updateButtons();
})();
