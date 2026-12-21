@push('js')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('ticketAttachmentModal');
    if (!modal) return;
    const image = document.getElementById('ticketAttachmentModalImage');
    const pdf = document.getElementById('ticketAttachmentModalPdf');
    const openLink = document.getElementById('ticketAttachmentModalOpen');
    const downloadLink = document.getElementById('ticketAttachmentModalDownload');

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

    document.querySelectorAll('[data-ticket-attachment-url]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            show(
                trigger.dataset.ticketAttachmentUrl || trigger.getAttribute('href'),
                trigger.dataset.ticketAttachmentType || 'image'
            );
        });
    });
});
</script>
@endpush

<div class="modal fade" id="ticketAttachmentModal" tabindex="-1" aria-labelledby="ticketAttachmentModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" style="max-width: 900px;">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-17" id="ticketAttachmentModalTitle">Attachment Preview</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center bg-light">
                <img src="" alt="Attachment Preview" class="img-fluid rounded border bg-white d-none" id="ticketAttachmentModalImage">
                <iframe src="about:blank" title="Attachment PDF Preview" width="100%" height="600px" class="border rounded bg-white d-none" id="ticketAttachmentModalPdf"></iframe>
            </div>
            <div class="modal-footer d-flex flex-wrap gap-2">
                <a href="#" target="_blank" rel="noopener" class="btn btn-primary" id="ticketAttachmentModalOpen">
                    <i class="ti ti-external-link me-1" aria-hidden="true"></i>Open in New Tab
                </a>
                <a href="#" download class="btn btn-outline-secondary" id="ticketAttachmentModalDownload">
                    <i class="ti ti-download me-1" aria-hidden="true"></i>Download
                </a>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
