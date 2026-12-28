{{-- Favicon, fonts, and the saved theme. Keep the script inline and above the stylesheets so a reload never flashes the wrong theme. --}}
<script>(function () { var t = null; try { t = localStorage.getItem('campusone-theme'); } catch (_) {} if (t !== 'light' && t !== 'dark') t = window.matchMedia && matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'; document.documentElement.setAttribute('data-theme', t); })();</script>
<meta name="theme-color" content="#f8fafc">
<link rel="icon" href="{{ asset('assets/img/favicon.ico') }}?v=campusone" sizes="any">
<link rel="icon" href="{{ asset('assets/img/brand/favicon.svg') }}" type="image/svg+xml">
<link rel="apple-touch-icon" href="{{ asset('assets/img/brand/apple-touch-icon.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400..700&family=Plus+Jakarta+Sans:wght@500..800&display=swap">
