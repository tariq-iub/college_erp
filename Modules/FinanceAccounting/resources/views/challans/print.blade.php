<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fee Voucher - {{ $challan->challan_no }}</title>
@unless ($isPdf) @include('partials.favicon') @endunless

    <style>
        @if(!$isPdf)
        @font-face { font-family: 'DejaVu Sans'; src: url('{{ asset('assets/fonts/voucher-dejavu-sans.ttf') }}') format('truetype'); font-weight: 400; }
        @font-face { font-family: 'DejaVu Sans'; src: url('{{ asset('assets/fonts/voucher-dejavu-sans-bold.ttf') }}') format('truetype'); font-weight: 700; }
        @endif
        @page { size: A4 landscape; margin: 7mm 6mm; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 0; color: #222; font-family: 'DejaVu Sans', sans-serif; font-size: 7.5pt; line-height: 1.18; }
        .actions { padding: 12px; margin-bottom: 12px; background: #f2f4f8; font-family: Arial, sans-serif; font-size: 14px; }
        .actions button, .actions a { display: inline-block; padding: 8px 12px; margin-right: 8px; border: 1px solid #4149a0; border-radius: 4px; background: #4149a0; color: #fff; text-decoration: none; font-size: 14px; cursor: pointer; }
        .actions label { display: inline-block; margin-right: 16px; }
        table { border-collapse: collapse; table-layout: fixed; }
        td, th { line-height: 9pt; }
        .copies { width: 100%; }
        .copy-cell { width: 33.333%; height: 190mm; padding: 0 3mm; vertical-align: top; }
        .copy-divider { border-right: 1px dashed #777; }
        .copy-content { position: relative; min-height: 190mm; }
        .status-stamp { position: absolute; top: 69mm; left: 50%; margin-left: -23mm; width: 46mm; height: 46mm; border: 2px solid; border-radius: 50%; text-align: center; font-size: 15pt; font-weight: bold; opacity: 0.27; z-index: 2; pointer-events: none; }
        .status-stamp-label { position: absolute; top: 19mm; left: 0; width: 100%; line-height: normal; }
        .status-stamp.paid { color: #198754; }
        .status-stamp.cancelled { color: #dc3545; font-size: 11pt; }
        .copy-title { margin: 0 0 2mm; padding: 1.1mm; text-align: center; font-size: 8pt; font-weight: bold; background: #e9ecef; border: 1px solid #b8bec5; }
        .header, .bank, .details, .fees, .fine-table, .signatures { width: 100%; }
        .header { margin-bottom: 2mm; }
        .header td { vertical-align: middle; }
        .logo-cell { width: 18mm; text-align: center; }
        .logo { display: inline-block; }
        .institute { text-align: center; padding: 0 1mm; overflow-wrap: break-word; word-wrap: break-word; }
        .institute-name { font-size: 9pt; font-weight: bold; line-height: 1.15; }
        .institute-detail { font-size: 7pt; margin-top: 0.8mm; }
        .bank { margin-bottom: 2mm; border: 1px solid #888; }
        .bank td { padding: 1mm 1.4mm; vertical-align: top; overflow-wrap: break-word; word-wrap: break-word; }
        .bank .bank-heading { background: #f4f6f9; font-weight: bold; }
        .details { margin-bottom: 2mm; border: 1px solid #aaa; }
        .details td { padding: 0.8mm 1.4mm; vertical-align: top; overflow-wrap: break-word; word-wrap: break-word; }
        .details .label { width: 38%; color: #444; }
        .details .value { width: 62%; font-weight: bold; }
        .fees, .fine-table { border: 1px solid #222; }
        .fees th, .fees td, .fine-table th, .fine-table td { border: 1px solid #aaa; padding: 0.8mm 1.4mm; vertical-align: top; overflow-wrap: break-word; word-wrap: break-word; }
        .fees th, .fine-table th { background: #f4f6f9; text-align: left; }
        .fees .amount, .fine-table .amount { width: 31%; text-align: right; white-space: nowrap; }
        .fees .total th { background: #e9ecef; border-top: 1px solid #222; }
        .fine-block { margin-top: 2mm; }
        .fine-table th { font-size: 7pt; }
        .words { padding-top: 2mm; }
        .words-line { border-bottom: 1px solid #aaa; height: 3.5mm; margin-left: 17mm; }
        .signatures { margin-top: 5mm; }
        .signatures td { width: 50%; text-align: center; vertical-align: bottom; padding: 0 2mm; font-size: 7pt; }
        .signature-line { border-top: 1px solid #555; padding-top: 1mm; }
        .note { margin-top: 2mm; font-size: 6.5pt; font-weight: bold; }
        .compact { font-size: 6.5pt; }
        .compact td, .compact th { line-height: 8pt; }
        .compact .copy-title { margin-bottom: 1mm; padding: .6mm; }
        .compact .header, .compact .bank, .compact .details { margin-bottom: 1mm; }
        .compact .bank td, .compact .details td, .compact .fees th, .compact .fees td, .compact .fine-table th, .compact .fine-table td { padding-top: .35mm; padding-bottom: .35mm; }
        .compact .fine-block { margin-top: 1mm; }
        .compact .signatures { margin-top: 3mm; }
        @if(!$isPdf)
        /* Match DomPDF's table-cell line-box spacing in browsers. */
        .bank td { padding-top: 1.5mm; padding-bottom: 1.5mm; }
        .details td, .fees th, .fees td, .fine-table th, .fine-table td { padding-top: 1.25mm; padding-bottom: 1.25mm; }
        .compact .bank td, .compact .details td, .compact .fees th, .compact .fees td, .compact .fine-table th, .compact .fine-table td { padding-top: .8mm; padding-bottom: .8mm; }
        @media screen { body { background: #e9edf3; } .sheet { background: #fff; max-width: 297mm; margin: 0 auto 16px; padding: 7mm 6mm; } }
        @endif
        @media print { .no-print { display: none !important; } .sheet { margin: 0; padding: 0; } }
    </style>
</head>
<body>
@if(!$isPdf)
<div class="actions no-print">
    <button type="button" onclick="window.print()">Print</button>
    <a id="pdf-link" href="{{ route(auth()->user()?->hasRole('student') ? 'student.challans.download' : 'challans.download-pdf', ['challan' => $challan, 'include_fine' => $includeFine ? 1 : 0]) }}">Download PDF</a>
    <label><input type="checkbox" id="include-fine" @checked($includeFine)> Include Late Payment Fine</label>
    <small>{{ $fineRules->isEmpty() ? 'The fine schedule is informational and does not change the challan total.' : 'The fine is added when a late payment is recorded.' }}</small>
    @if(!$institution || !$bank)<p role="status">{{ !$institution ? 'No institution is configured. ' : '' }}{{ !$bank ? 'No active collection account is configured.' : '' }}</p>@endif
</div>
@endif
@include('financeaccounting::challans.partials.voucher-copies')
@if(!$isPdf)
<script>
(() => {
    const toggle = document.getElementById('include-fine'), link = document.getElementById('pdf-link');
    toggle.addEventListener('change', () => {
        document.querySelectorAll('.fine-block').forEach(block => { block.style.display = toggle.checked ? '' : 'none'; });
        const url = new URL(link.href); url.searchParams.set('include_fine', toggle.checked ? '1' : '0'); link.href = url.toString();
    });
})();
</script>
@endif
</body>
</html>
