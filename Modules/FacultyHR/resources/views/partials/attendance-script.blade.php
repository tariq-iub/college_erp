<script>
document.querySelectorAll('form[data-self-attendance][data-geofence-enabled="1"]').forEach(form => {
    const buttons = [...form.querySelectorAll('button[name="action"]')];
    const status = form.querySelector('[data-attendance-status]');
    const statusText = form.querySelector('[data-attendance-status-text]');
    const say = text => { statusText.textContent = text; status.hidden = !text; };
    // Always show messages as text: they can contain the institution's name.
    const notify = (icon, title, text) => window.Swal ? Swal.fire({ icon, title, text, confirmButtonText: 'OK', confirmButtonColor: '#4f46e5' }) : Promise.resolve(window.alert(text));

    form.addEventListener('submit', async event => {
        event.preventDefault();
        const action = event.submitter?.value;
        if (!action || form.dataset.busy) return;
        form.dataset.busy = '1';
        const wasDisabled = buttons.map(button => button.disabled);
        buttons.forEach(button => { button.disabled = true; });

        try {
            say('Verifying campus location...');
            const { latitude, longitude } = await window.erpLocate('mark attendance');
            say(action === 'in' ? 'Checking in...' : 'Checking out...');
            let response;
            try {
                // form.action would be the buttons named "action", not the address.
                response = await fetch(form.getAttribute('action'), {
                    method: 'POST',
                    headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': form.querySelector('[name="_token"]').value },
                    body: JSON.stringify({ action, latitude, longitude }),
                });
            } catch (_) {
                throw new Error('Could not reach the server. Please check your connection and try again.');
            }
            const body = await response.json().catch(() => ({}));
            if ([401, 419].includes(response.status)) throw new Error('Your session has expired. Please reload the page and sign in again.');
            if (response.status === 422) throw new Error(Object.values(body.errors || {})[0]?.[0] || body.message);
            if (!response.ok || !body.message) throw new Error('Attendance could not be saved. Please reload the page and try again.');
            say('');
            await notify('success', 'Success', body.message);
            window.location.reload();
        } catch (error) {
            say('');
            buttons.forEach((button, index) => { button.disabled = wasDisabled[index]; });
            delete form.dataset.busy;
            notify('error', 'Attendance Not Marked', error.message);
        }
    });
});
</script>
