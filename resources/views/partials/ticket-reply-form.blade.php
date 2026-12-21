{{-- Reusable ticket/reply reply form with optional attachment. Expects $action and $closed (bool). --}}
@if (! $closed)
    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="ticket-reply-form">
        @csrf
        <div class="card-body border-top">
            <label for="reply-message" class="form-label">Reply Message <span class="text-danger">*</span></label>
            <textarea id="reply-message" name="message" class="form-control @error('message') is-invalid @enderror" rows="3" maxlength="10000" required>{{ old('message') }}</textarea>
            @error('message')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <div class="mt-3">
                <label for="reply-attachment" class="form-label">Attachment (Optional)</label>
                <input type="file"
                       class="form-control @error('attachment') is-invalid @enderror"
                       id="reply-attachment"
                       name="attachment"
                       accept=".jpg,.jpeg,.png,.pdf"
                       aria-describedby="reply-attachment-help reply-attachment-error">
                <div class="form-text" id="reply-attachment-help">Allowed formats: JPG, JPEG, PNG, PDF (Max size: 2 MB)</div>
                <div class="text-danger small mt-1 d-none" id="reply-attachment-error" role="alert" aria-live="polite"></div>
                @error('attachment')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            @isset($statusOptions)
                <div class="mt-3">
                    <label for="reply-status" class="form-label">Update Ticket Status</label>
                    <select id="reply-status" name="status" class="form-select">
                        @foreach ($statusOptions as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $currentStatus) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            @endisset
        </div>
        <div class="card-footer">
            <button class="btn btn-primary" type="submit">Send Reply</button>
        </div>
    </form>
@endif

@once
@push('js')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
    const allowedMimeTypes = ['image/jpeg', 'image/png', 'application/pdf'];
    const maxFileSize = 2 * 1024 * 1024;

    const validate = (input, errorEl) => {
        errorEl.textContent = '';
        errorEl.classList.add('d-none');
        const file = input.files[0];
        if (!file) return true;

        const extension = file.name.split('.').pop().toLowerCase();
        if (!allowedExtensions.includes(extension) || (file.type && !allowedMimeTypes.includes(file.type))) {
            errorEl.textContent = 'Only JPG, JPEG, PNG, and PDF files are allowed.';
            errorEl.classList.remove('d-none');
            input.value = '';
            return false;
        }

        if (file.size > maxFileSize) {
            errorEl.textContent = 'File size must not exceed 2 MB.';
            errorEl.classList.remove('d-none');
            input.value = '';
            return false;
        }

        return true;
    };

    document.querySelectorAll('.ticket-reply-form').forEach((form) => {
        const input = form.querySelector('input[type="file"]');
        const errorEl = form.querySelector('#reply-attachment-error');
        if (!input || !errorEl) return;

        input.addEventListener('change', () => validate(input, errorEl));
        form.addEventListener('submit', (event) => {
            if (!validate(input, errorEl)) {
                event.preventDefault();
                input.focus();
            }
        });
    });
});
</script>
@endpush
@endonce
