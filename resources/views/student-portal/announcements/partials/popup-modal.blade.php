@php
    $announcementPayload = $unreadAnnouncements->map(function ($announcement) {
        $media = $announcement->getFirstMedia('attachments');
        $extension = $media ? strtolower(pathinfo($media->file_name, PATHINFO_EXTENSION)) : '';
        $displayDate = $announcement->published_at ?? $announcement->created_at;

        return [
            'id' => $announcement->id,
            'title' => $announcement->title,
            'type' => $announcement->typeLabel(),
            'date' => $displayDate?->format(setting('date_format', 'd-m-Y') . ' ' . setting('time_format', 'H:i')),
            'message' => $announcement->message,
            'attachment_url' => $media?->url,
            'attachment_type' => $media ? ($extension === 'pdf' ? 'pdf' : 'image') : null,
            'show_url' => route('student.announcements.show', $announcement),
            'read_url' => route('student.announcements.read', $announcement),
        ];
    })->values();
@endphp

<script type="application/json" id="unread-announcements-data">{!! json_encode($announcementPayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>

<div class="modal fade" id="announcementPopupModal" tabindex="-1" aria-labelledby="announcementPopupTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" style="max-width: 900px;">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-17" id="announcementPopupTitle">News / Announcement</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge bg-light text-dark" id="announcementPopupType"></span>
                    <span class="small text-secondary" id="announcementPopupDate"></span>
                    <span class="badge bg-warning text-dark ms-auto d-none" id="announcementPopupCounter"></span>
                </div>
                <h3 class="fs-20 mb-3" id="announcementPopupHeading"></h3>
                <div id="announcementPopupMessage" class="mb-3" style="white-space: pre-wrap"></div>
                <div id="announcementPopupAttachment" class="mb-0 text-center"></div>
            </div>
            <div class="modal-footer d-flex flex-wrap gap-2">
                <a href="#" class="btn btn-outline-primary" id="announcementPopupView">
                    <i class="ti ti-external-link me-1" aria-hidden="true"></i>View Full Details
                </a>
                <a href="#" download class="btn btn-outline-secondary d-none" id="announcementPopupDownload">
                    <i class="ti ti-download me-1" aria-hidden="true"></i>Download Attachment
                </a>
                <button type="button" class="btn btn-primary" id="announcementPopupRead">
                    <i class="ti ti-check me-1" aria-hidden="true"></i>Mark as Read
                </button>
            </div>
        </div>
    </div>
</div>

@push('js')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const dataScript = document.getElementById('unread-announcements-data');
    const modalElement = document.getElementById('announcementPopupModal');
    if (!dataScript || !modalElement) return;

    let items = [];
    try { items = JSON.parse(dataScript.textContent || '[]'); } catch (error) { items = []; }
    if (!Array.isArray(items) || items.length === 0) return;

    const typeEl = document.getElementById('announcementPopupType');
    const dateEl = document.getElementById('announcementPopupDate');
    const counterEl = document.getElementById('announcementPopupCounter');
    const headingEl = document.getElementById('announcementPopupHeading');
    const messageEl = document.getElementById('announcementPopupMessage');
    const attachmentEl = document.getElementById('announcementPopupAttachment');
    const viewLink = document.getElementById('announcementPopupView');
    const downloadLink = document.getElementById('announcementPopupDownload');
    const readButton = document.getElementById('announcementPopupRead');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    const sidebarBadge = document.getElementById('student-announcements-badge');

    const updateSidebarBadge = (count) => {
        if (!sidebarBadge || typeof count !== 'number') return;
        sidebarBadge.textContent = count;
        sidebarBadge.classList.toggle('d-none', count <= 0);
    };

    const renderAttachment = (item) => {
        attachmentEl.innerHTML = '';
        downloadLink.classList.add('d-none');
        downloadLink.setAttribute('href', '#');
        if (!item.attachment_url) return;

        if (item.attachment_type === 'pdf') {
            const frame = document.createElement('iframe');
            frame.src = item.attachment_url;
            frame.title = 'Announcement PDF Preview';
            frame.className = 'border rounded w-100';
            frame.style.height = '360px';
            attachmentEl.appendChild(frame);
        } else {
            const image = document.createElement('img');
            image.src = item.attachment_url;
            image.alt = 'Announcement Attachment';
            image.className = 'img-fluid rounded border';
            image.style.maxHeight = '280px';
            attachmentEl.appendChild(image);
        }

        downloadLink.setAttribute('href', item.attachment_url);
        downloadLink.classList.remove('d-none');
    };

    const render = () => {
        const item = items[0];
        if (!item) {
            bootstrap.Modal.getOrCreateInstance(modalElement).hide();
            return;
        }
        typeEl.textContent = item.type || 'Announcement';
        dateEl.textContent = item.date || '';
        headingEl.textContent = item.title || '';
        messageEl.textContent = item.message || '';
        viewLink.setAttribute('href', item.show_url || '#');
        renderAttachment(item);

        if (items.length > 1) {
            counterEl.textContent = items.length + ' Unread';
            counterEl.classList.remove('d-none');
        } else {
            counterEl.classList.add('d-none');
        }
    };

    readButton.addEventListener('click', async () => {
        const item = items[0];
        if (!item || readButton.disabled) return;
        readButton.disabled = true;
        try {
            const response = await fetch(item.read_url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            if (!response.ok) throw new Error('Unable to mark announcement as read.');
            const data = await response.json();
            updateSidebarBadge(data.unread_count);
            items.shift();
            render();
        } catch (error) {
            if (window.Swal) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Unable to mark the announcement as read. Please try again.'
                });
            }
        } finally {
            readButton.disabled = false;
        }
    });

    render();
    bootstrap.Modal.getOrCreateInstance(modalElement).show();
});
</script>
@endpush
