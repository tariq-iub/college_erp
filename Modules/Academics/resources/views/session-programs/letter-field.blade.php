@php($letter = isset($sessionProgram) ? $sessionProgram->getFirstMedia() : null)
@if ($section === 'input')
<div class="col-12">
    <div class="border rounded-3 p-3 p-md-4 bg-light">
        <div class="d-flex flex-wrap align-items-start gap-3 mb-3">
            <span class="rounded-3 bg-white border p-3 text-primary">
                <i class="ti ti-file-certificate fs-4" aria-hidden="true"></i>
            </span>
            <div>
                <h2 class="fs-5 mb-1">Affiliation or Renewal Letter</h2>
                <p class="text-secondary mb-0">Add an image or PDF of the letter for this session program. If you replace it later, the earlier letter is kept.</p>
            </div>
        </div>
        <label for="letter" class="form-label">Letter File <span class="text-secondary fw-normal">(Optional)</span></label>
        <input type="file" id="letter" name="letter" accept="image/jpeg,image/png,image/webp,application/pdf"
               class="form-control @error('letter') is-invalid @enderror" aria-describedby="letter-help">
        <div id="letter-help" class="form-text">JPG, PNG, WebP or PDF, up to 10 MB.</div>
        @error('letter')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
@else
<div class="col-md-5">
    <div class="border rounded-3 p-3 p-md-4 bg-light h-100">
        <div id="letter-preview" class="{{ $letter ? '' : 'd-none' }}">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                <strong id="letter-preview-title">{{ $letter ? 'Current Letter' : 'Letter Preview' }}</strong>
                @if ($letter)
                    <a href="{{ $letter->url }}" target="_blank" rel="noopener" id="letter-original">Open Full Size <i class="ti ti-external-link" aria-hidden="true"></i></a>
                @endif
            </div>
            <div class="bg-white border rounded-3 p-2 p-md-3 text-center">
                <img id="letter-preview-image" @if ($letter && ! $letter->isPdf()) src="{{ $letter->url }}" @endif
                     alt="Affiliation or renewal letter preview" class="img-fluid rounded {{ $letter?->isPdf() ? 'd-none' : '' }}" style="max-height: 75vh; width: auto;">
                <iframe id="letter-preview-pdf" src="{{ $letter?->isPdf() ? $letter->url : 'about:blank' }}" title="Affiliation or renewal letter preview"
                        class="w-100 border-0 rounded {{ $letter?->isPdf() ? '' : 'd-none' }}" style="height: 75vh;"></iframe>
            </div>
        </div>
        <div id="letter-preview-empty" class="text-center text-secondary py-5 {{ $letter ? 'd-none' : '' }}">
            <i class="ti ti-photo fs-2 d-block mb-2" aria-hidden="true"></i>
            Select a letter file to preview it here.
        </div>
    </div>
</div>

@push('scripts')
<script>
(() => {
    const input = document.getElementById('letter');
    const preview = document.getElementById('letter-preview');
    const empty = document.getElementById('letter-preview-empty');
    const image = document.getElementById('letter-preview-image');
    const pdf = document.getElementById('letter-preview-pdf');
    const title = document.getElementById('letter-preview-title');
    const original = document.getElementById('letter-original');
    const saved = @json($letter ? ['url' => $letter->url, 'pdf' => $letter->isPdf()] : null);
    let objectUrl = null;

    const show = (url, isPdf) => {
        image.classList.toggle('d-none', isPdf);
        pdf.classList.toggle('d-none', !isPdf);
        if (isPdf) image.removeAttribute('src');
        else image.src = url;
        pdf.src = isPdf ? url : 'about:blank';
    };

    input.addEventListener('change', () => {
        if (objectUrl) URL.revokeObjectURL(objectUrl);
        objectUrl = null;
        const file = input.files[0];
        if (file) {
            objectUrl = URL.createObjectURL(file);
            show(objectUrl, file.type === 'application/pdf');
            title.textContent = 'New Letter Preview';
            preview.classList.remove('d-none');
        } else {
            if (saved) show(saved.url, saved.pdf);
            title.textContent = 'Current Letter';
            preview.classList.toggle('d-none', !saved);
        }
        if (original) original.classList.toggle('d-none', Boolean(file));
        empty.classList.toggle('d-none', Boolean(file || saved));
    });
})();
</script>
@endpush
@endif
