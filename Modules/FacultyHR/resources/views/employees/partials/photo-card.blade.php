@php($defaultPhoto = asset('assets/img/user.jpg'))
{{-- The picture is saved by its own request. The file input has no name, so the employee form never sends it. --}}
<div class="card shadow-sm" id="employee-photo" data-url="{{ route('facultyhr.photo.store', $employee) }}" data-default="{{ $defaultPhoto }}">
    <div class="card-header bg-white fw-semibold">Employee Picture</div>
    <div class="card-body text-center">
        <div class="d-inline-block position-relative mb-3">
            <img src="{{ $employee->photo_url ?? $defaultPhoto }}" alt="Picture of {{ $employee->name }}" class="rounded-circle border object-fit-cover" width="112" height="112">
            <span class="position-absolute top-50 start-50 translate-middle" data-photo-loading hidden><span class="spinner-border text-primary" aria-hidden="true"></span></span>
            <button type="button" class="btn btn-sm btn-primary position-absolute bottom-0 end-0" data-photo-edit aria-label="Edit Employee Picture" aria-describedby="photo-help" title="Edit Employee Picture"><i class="ti ti-pencil" aria-hidden="true"></i></button>
        </div>
        <input type="file" id="photo" accept="image/png,image/jpeg,image/webp" aria-label="Employee Picture" hidden>
        <h3 class="fs-18 mb-1 text-break">{{ $employee->name }}</h3>
        <p class="text-secondary text-break mb-3">{{ $employee->email }}</p>
        <x-status-badge :active="$employee->status === 'active' ? true : ($employee->status === 'inactive' ? false : null)" :label="Str::headline($employee->status)" />
        <p id="photo-help" class="form-text mt-3 mb-0">JPG, PNG, or WebP, up to 2 MB. Saved as soon as you choose it.</p>
        <button type="button" class="btn btn-link btn-sm text-danger mt-1" data-photo-remove @if (! $employee->photo_url) hidden @endif>Remove Picture</button>
        <span class="visually-hidden" role="status" data-photo-status></span>
    </div>
</div>

@push('scripts')
<script>
(() => {
    const card = document.getElementById('employee-photo'), input = document.getElementById('photo'), image = card.querySelector('img');
    const [edit, remove, loading, status] = ['edit', 'remove', 'loading', 'status'].map(name => card.querySelector(`[data-photo-${name}]`));
    let busy = false;

    function setBusy(value) {
        busy = edit.disabled = remove.disabled = value;
        loading.hidden = !value;
        image.classList.toggle('opacity-50', value);
        status.textContent = value ? 'Saving the picture.' : '';
    }

    async function send(options) {
        let response;
        try {
            response = await fetch(card.dataset.url, {
                ...options,
                credentials: 'same-origin',
                headers: {Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
            });
        } catch {
            throw new Error('The connection was lost. Check your internet connection and try again.');
        }
        const data = await response.json().catch(() => null);
        if (response.ok && data?.message) return data;
        if (response.status === 422 && data?.errors) throw new Error(Object.values(data.errors)[0][0]);
        if ([401, 419].includes(response.status)) throw new Error('Your session has expired. Refresh the page and sign in again.');
        if (response.status === 403) throw new Error('You do not have permission to change this picture.');
        if (response.status === 413) throw new Error('The picture is too large. Choose one up to 2 MB.');
        throw new Error('The picture could not be saved. Please try again.');
    }

    async function save(options, preview) {
        const previous = image.src;
        setBusy(true);
        if (preview) image.src = preview;
        try {
            const data = await send(options);
            image.src = data.photo_url ?? card.dataset.default;
            remove.hidden = !data.photo_url;
            Swal.fire({toast: true, position: 'top-end', icon: 'success', titleText: data.message, showConfirmButton: false, timer: 2500});
        } catch (error) {
            image.src = previous;
            Swal.fire({icon: 'error', titleText: 'Picture Not Saved', text: error.message, confirmButtonText: 'OK'});
        } finally {
            setBusy(false);
            if (preview) URL.revokeObjectURL(preview);
        }
    }

    edit.addEventListener('click', () => input.click());
    input.addEventListener('change', () => {
        const file = input.files[0];
        if (!file || busy) return;
        const body = new FormData();
        body.append('photo', file);
        input.value = ''; // Choosing the same file again must trigger another change.
        save({method: 'POST', body}, URL.createObjectURL(file));
    });
    remove.addEventListener('click', async () => {
        if (await window.erpConfirmDelete({message: 'Remove this employee picture?', title: 'Remove Picture', button: 'Remove'})) save({method: 'DELETE'});
    });
    window.addEventListener('beforeunload', event => { if (busy) event.preventDefault(); });
})();
</script>
@endpush
