@extends('layouts.app')
@section('title', 'New Support Ticket')

@section('content')
<div class="content">
    <x-page-header title="New Support Ticket">
        <x-slot:actions>
            <a class="btn btn-outline-secondary" href="{{ route('student.tickets.index') }}">
                <i class="ti ti-arrow-left me-1" aria-hidden="true"></i>Back to Tickets
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    <form class="card" id="ticket-create-form" method="POST" action="{{ route('student.tickets.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="card-header">
            <h2 class="fs-17 mb-0">Ticket Details</h2>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="category">Category <span class="text-danger">*</span></label>
                    <select class="form-select erp-select2 @error('category') is-invalid @enderror" id="category" name="category" required>
                        @foreach(['Finance / Fee', 'Academics', 'Admissions', 'IT / Portal', 'Other'] as $value)
                            <option @selected(old('category') === $value)>{{ $value }}</option>
                        @endforeach
                    </select>
                    @error('category')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="priority">Priority <span class="text-danger">*</span></label>
                    <select class="form-select erp-select2 @error('priority') is-invalid @enderror" id="priority" name="priority" required>
                        @foreach(['low', 'medium', 'high'] as $value)
                            <option value="{{ $value }}" @selected(old('priority', 'medium') === $value)>{{ ucfirst($value) }}</option>
                        @endforeach
                    </select>
                    @error('priority')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label class="form-label" for="subject">Subject <span class="text-danger">*</span></label>
                    <input class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" value="{{ old('subject') }}" maxlength="255" required>
                    @error('subject')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label class="form-label" for="description">Description <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5" maxlength="10000" required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label class="form-label" for="attachment">Attachment / Supporting Document (Optional)</label>
                    <input type="file"
                           class="form-control @error('attachment') is-invalid @enderror"
                           id="attachment"
                           name="attachment"
                           accept=".jpg,.jpeg,.png,.pdf"
                           aria-describedby="attachment-help attachment-error">
                    <div class="form-text" id="attachment-help">You can only upload an Image (JPG, JPEG, PNG) or PDF file. Maximum file size: 2 MB (files larger than 2 MB are not allowed).</div>
                    <div class="text-danger small mt-1 d-none" id="attachment-error" role="alert" aria-live="polite"></div>
                    @error('attachment')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button class="btn btn-primary" type="submit">Create Ticket</button>
            <a class="btn btn-outline-secondary" href="{{ route('student.tickets.index') }}">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('css')
<link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">
@endpush
@push('js')
<script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    $('.erp-select2').select2({
        width: '100%',
        selectionCssClass: 'form-select erp-select2-selection',
        dropdownCssClass: 'erp-select2-dropdown',
    });

    const form = document.getElementById('ticket-create-form');
    const attachmentInput = document.getElementById('attachment');
    const attachmentError = document.getElementById('attachment-error');
    const allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
    const allowedMimeTypes = ['image/jpeg', 'image/png', 'application/pdf'];
    const maxFileSize = 2 * 1024 * 1024;

    const showError = (message) => {
        attachmentError.textContent = message;
        attachmentError.classList.remove('d-none');
    };

    const clearError = () => {
        attachmentError.textContent = '';
        attachmentError.classList.add('d-none');
    };

    const validateAttachment = () => {
        clearError();
        const file = attachmentInput.files[0];
        if (!file) return true;

        const extension = file.name.split('.').pop().toLowerCase();
        if (!allowedExtensions.includes(extension) || (file.type && !allowedMimeTypes.includes(file.type))) {
            showError('Only JPG, JPEG, PNG, and PDF files are allowed.');
            attachmentInput.value = '';
            return false;
        }

        if (file.size > maxFileSize) {
            showError('File size must not exceed 2 MB.');
            attachmentInput.value = '';
            return false;
        }

        return true;
    };

    attachmentInput.addEventListener('change', validateAttachment);

    form.addEventListener('submit', (event) => {
        if (!validateAttachment()) {
            event.preventDefault();
            attachmentInput.focus();
        }
    });
});
</script>
@endpush
