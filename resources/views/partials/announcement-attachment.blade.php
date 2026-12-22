{{-- Renders an announcement attachment (Media|null) with modal preview triggers and download. --}}
@php
    $extension = $attachment ? strtolower(pathinfo($attachment->file_name, PATHINFO_EXTENSION)) : '';
    $isImage = in_array($extension, ['jpg', 'jpeg', 'png'], true);
    $isPdf = $extension === 'pdf';
@endphp

@if ($attachment)
    @if ($isImage)
        <button type="button"
                class="p-0 border rounded bg-white mb-2 d-block"
                data-announcement-attachment-url="{{ $attachment->url }}"
                data-announcement-attachment-type="image"
                aria-label="Preview Attachment">
            <img src="{{ $attachment->url }}" alt="Announcement Attachment" class="img-fluid rounded" style="max-height: 200px;">
        </button>
    @elseif ($isPdf)
        <div class="card mb-2">
            <div class="card-body d-flex align-items-center gap-3 py-2">
                <i class="ti ti-file-type-pdf fs-2 text-danger" aria-hidden="true"></i>
                <div class="flex-grow-1">
                    <div class="fw-semibold">PDF Document</div>
                    <div class="small text-secondary">Click to preview the attached PDF.</div>
                </div>
                <button type="button"
                        class="btn btn-outline-primary btn-sm"
                        data-announcement-attachment-url="{{ $attachment->url }}"
                        data-announcement-attachment-type="pdf">
                    <i class="ti ti-eye me-1" aria-hidden="true"></i>Preview PDF
                </button>
            </div>
        </div>
    @endif
    <div class="d-flex flex-wrap gap-2">
        <button type="button"
                class="btn btn-outline-primary btn-sm"
                data-announcement-attachment-url="{{ $attachment->url }}"
                data-announcement-attachment-type="{{ $isPdf ? 'pdf' : 'image' }}">
            <i class="ti ti-eye me-1" aria-hidden="true"></i>View Attachment
        </button>
        <a href="{{ $attachment->url }}" download class="btn btn-outline-secondary btn-sm">
            <i class="ti ti-download me-1" aria-hidden="true"></i>Download Attachment
        </a>
    </div>
@endif
