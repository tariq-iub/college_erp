@if (is_string($message ?? null) && $message !== '')
    <noscript><div class="alert alert-secondary" role="status">{{ $message }}</div></noscript>
    <div id="success-alert-fallback" class="alert alert-secondary" role="status" hidden>{{ $message }}</div>
    <script src="{{ asset('assets/plugins/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <script>
        if (window.Swal) {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: {{ Illuminate\Support\Js::from($message) }},
                confirmButtonText: 'OK',
                confirmButtonColor: '#4249bb'
            });
        } else {
            document.getElementById('success-alert-fallback').hidden = false;
        }
    </script>
@endif
