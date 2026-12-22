@push('js')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('announcementAttachmentModal');
    if (!modal) return;
    const image = document.getElementById('announcementAttachmentModalImage');
    const pdf = document.getElementById('announcementAttachmentModalPdf');
    const openLink = document.getElementById('announcementAttachmentModalOpen');
    const downloadLink = document.getElementById('announcementAttachmentModalDownload');

    const show = (url, type) => {
        image.classList.add('d-none');
        pdf.classList.add('d-none');
        image.removeAttribute('src');
        pdf.setAttribute('src', 'about:blank');

        if (type === 'pdf') {
            pdf.setAttribute('src', url);
            pdf.classList.remove('d-none');
        } else {
            image.setAttribute('src', url);
            image.classList.remove('d-none');
        }

        openLink.setAttribute('href', url);
        downloadLink.setAttribute('href', url);
        bootstrap.Modal.getOrCreateInstance(modal).show();
    };

    document.querySelectorAll('[data-announcement-attachment-url]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            show(
                trigger.dataset.announcementAttachmentUrl || trigger.getAttribute('href'),
                trigger.dataset.announcementAttachmentType || 'image'
            );
        });
    });
});
</script>
@endpush

<div class="modal fade" id="announcementAttachmentModal" tabindex="-1" aria-labelledby="announcementAttachmentModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" style="max-width: 900px;">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-17" id="announcementAttachmentModalTitle">Attachment Preview</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center bg-light">
                <img src="" alt="Attachment Preview" class="img-fluid rounded border bg-white d-none" id="announcementAttachmentModalImage">
                <iframe src="about:blank" title="Attachment PDF Preview" width="100%" height="600px" class="border rounded bg-white d-none" id="announcementAttachmentModalPdf"></iframe>
            </div>
            <div class="modal-footer d-flex flex-wrap gap-2">
                <a href="#" target="_blank" rel="noopener" class="btn btn-primary" id="announcementAttachmentModalOpen">
                    <i class="ti ti-external-link me-1" aria-hidden="true"></i>Open in New Tab
                </a>
                <a href="#" download class="btn btn-outline-secondary" id="announcementAttachmentModalDownload">
                    <i class="ti ti-download me-1" aria-hidden="true"></i>Download
                </a>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
