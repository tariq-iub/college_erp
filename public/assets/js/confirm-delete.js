(() => {
    const approved = new WeakSet();
    const pending = new WeakSet();

    window.erpConfirmDelete = async ({ message, title = 'Confirm Deletion', button = 'Delete' }) => {
        if (!window.Swal) return window.confirm(message);
        return (await window.Swal.fire({
            icon: 'warning',
            title,
            text: message,
            showCancelButton: true,
            confirmButtonText: button,
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#be123c',
            cancelButtonColor: '#475569',
            reverseButtons: true,
        })).isConfirmed;
    };

    window.erpConfirmRestore = async ({ message, title = 'Confirm Restoration', button = 'Restore' }) => {
        if (!window.Swal) return window.confirm(message);
        return (await window.Swal.fire({
            icon: 'question',
            title,
            text: message,
            showCancelButton: true,
            confirmButtonText: button,
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#047857',
            cancelButtonColor: '#475569',
            reverseButtons: true,
        })).isConfirmed;
    };

    document.addEventListener('submit', async (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        const restoring = form.hasAttribute('data-confirm-restore');
        if (!restoring && !form.hasAttribute('data-confirm-delete')) return;
        if (approved.has(form)) {
            approved.delete(form);
            return;
        }

        event.preventDefault();
        if (pending.has(form)) return;
        pending.add(form);
        const submitter = event.submitter;
        const message = restoring
            ? (form.dataset.confirmRestore || 'Are you sure you want to restore this record?')
            : (form.dataset.confirmDelete || 'Are you sure you want to delete this record?');

        try {
            const confirmed = await (restoring ? window.erpConfirmRestore : window.erpConfirmDelete)({
                message,
                title: form.dataset.confirmTitle || (restoring ? 'Confirm Restoration' : 'Confirm Deletion'),
                button: form.dataset.confirmButton || (restoring ? 'Restore' : 'Delete'),
            });

            if (confirmed) {
                approved.add(form);
                if (submitter && submitter.form === form) form.requestSubmit(submitter);
                else form.requestSubmit();
            }
        } finally {
            approved.delete(form);
            pending.delete(form);
        }
    });
})();
