<div class="feedback-messages" aria-live="polite">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-start" role="status">
            <i class="ti ti-circle-check fs-20 me-2 mt-1" aria-hidden="true"></i>
            <div class="flex-grow-1">{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Dismiss success message"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-start" role="alert">
            <i class="ti ti-alert-circle fs-20 me-2 mt-1" aria-hidden="true"></i>
            <div class="flex-grow-1">{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Dismiss error message"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center mb-2">
                <i class="ti ti-alert-triangle fs-20 me-2" aria-hidden="true"></i>
                <strong>Please correct the following:</strong>
            </div>
            <ul class="mb-0 ps-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Dismiss validation errors"></button>
        </div>
    @endif
</div>
