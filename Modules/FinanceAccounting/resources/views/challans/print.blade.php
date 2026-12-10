<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fee Voucher - {{ $challan->challan_no }}</title>
    <style>
        @page { size: A4 landscape; margin: 8mm 6mm; }
        * { box-sizing: border-box; }
        body { margin: 0; color: #000; font-family: DejaVu Sans, sans-serif; font-size: 7.2pt; }
        .actions { padding: 12px; margin-bottom: 12px; background: #f2f4f8; font-family: Arial, sans-serif; font-size: 14px; }
        .actions button, .actions a { display: inline-block; padding: 8px 12px; margin-right: 8px; border: 1px solid #4149a0; border-radius: 4px; background: #4149a0; color: #fff; text-decoration: none; font-size: 14px; cursor: pointer; }
        .actions label { display: inline-block; margin-right: 16px; }
        .copies { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .copy-cell { width: 33.333%; height: 185mm; vertical-align: top; padding: 0 4mm; }
        .copy-content { position: relative; min-height: 185mm; }
        .status-stamp { position: absolute; top: 68mm; left: 50%; margin-left: -23mm; width: 46mm; height: 46mm; border: 2px solid; border-radius: 50%; text-align: center; font-family: DejaVu Sans, sans-serif; font-size: 15pt; font-weight: bold; opacity: 0.27; z-index: 2; pointer-events: none; }
        .status-stamp-label { position: absolute; top: 19mm; left: 0; width: 100%; line-height: normal; }
        .status-stamp.paid { color: #198754; }
        .status-stamp.cancelled { color: #dc3545; font-size: 11pt; }
        .copy-divider { border-right: 1px dashed #000; }
        .copy-title { text-align: center; font-style: italic; font-weight: bold; font-size: 9pt; margin: 2mm 0 3mm; }
        .voucher-meta, .institute, .details, .fees, .fine-table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .voucher-meta { margin-bottom: 2mm; }
        .voucher-meta td { padding: 0; white-space: nowrap; }
        .voucher-meta .voucher-number { width: 31%; }
        .voucher-meta .date-label { width: 35%; text-align: right; }
        .institute td { vertical-align: middle; }
        .logo-cell { width: 18mm; text-align: center; }
        .logo { max-width: 17mm; max-height: 17mm; }
        .institution-name { font-family: DejaVu Serif, serif; text-align: center; font-size: 10pt; font-weight: bold; line-height: 1.15; overflow-wrap: anywhere; }
        .institution-address { font-size: 8pt; font-weight: bold; }
        .contact { font-family: DejaVu Sans, sans-serif; font-size: 7pt; font-weight: normal; }
        .bank-info { text-align: center; font-weight: bold; line-height: 1.4; margin: 2mm 0; }
        .bank-name { font-size: 9pt; }
        .details { border-left: 1px solid #000; margin-bottom: 3mm; }
        .details td { padding: 0.65mm 1.5mm; vertical-align: top; overflow-wrap: anywhere; }
        .details .label { width: 43%; }
        .fees th, .fees td, .fine-table th, .fine-table td { border: 1px solid #000; padding: 0.65mm 1.5mm; vertical-align: top; overflow-wrap: anywhere; }
        .fees th, .fine-table th { text-align: center; }
        .fees .amount, .fine-table .amount { width: 32%; text-align: right; white-space: nowrap; }
        .total th { text-align: center; }
        .fine-block { margin-top: 2mm; }
        .fine-block-title { font-weight: bold; margin-bottom: 1mm; }
        .words { padding-top: 1mm; }
        .words-line { border-bottom: 1px solid #000; height: 4mm; margin-left: 20mm; }
        .signature { margin-top: 6mm; font-size: 7.5pt; }
        .note { margin-top: 2mm; font-family: DejaVu Serif, serif; font-size: 6.3pt; font-weight: bold; }
        .compact { font-size: 6.3pt; }
        .compact .copy-title { margin: 1mm 0 2mm; }
        .compact .voucher-meta { margin-bottom: 1mm; }
        .compact .details { margin-bottom: 1mm; }
        .compact .details td, .compact .fees th, .compact .fees td, .compact .fine-table td { padding-top: 0.2mm; padding-bottom: 0.2mm; }
        .compact .fine-block { margin-top: 1mm; }
        .compact .words-line { height: 3mm; }
        .compact .signature { margin-top: 3mm; }
        @if(!$isPdf)
        @media screen { body { background: #e9edf3; } .sheet { background: #fff; max-width: 297mm; margin: 0 auto 16px; padding: 8mm 6mm; } }
        @endif
        @media print { .no-print { display: none !important; } .sheet { margin: 0; padding: 0; } }
    </style>
</head>
<body>
@if(!$isPdf)
<div class="actions no-print">
    <button type="button" onclick="window.print()">Print</button>
    <a id="pdf-link" href="{{ route('challans.download-pdf', ['challan' => $challan, 'include_fine' => $includeFine ? 1 : 0]) }}">Download PDF</a>
    <label><input type="checkbox" id="include-fine" @checked($includeFine)> Include Late Payment Fine</label>
    <small>The fine schedule is informational and does not change the challan total.</small>
    @if(!$institution || !$bank)<p role="status">{{ !$institution ? 'No institution is configured. ' : '' }}{{ !$bank ? 'No active collection account is configured.' : '' }}</p>@endif
</div>
@endif
@php
    $student = $challan->enrollment?->student;
    $studentName = trim(($student?->first_name ?? '').' '.($student?->last_name ?? '')) ?: '—';
    $program = $challan->enrollment?->sessionProgram?->program?->title ?: '—';
    $rollNumber = $challan->enrollment?->college_roll_number ?: '—';
@endphp
<div class="sheet {{ $challan->items->count() >= 6 ? 'compact' : '' }}">
<table class="copies" role="presentation"><tr>
@foreach (["Bank's Copy", "College's Copy", "Student's Copy"] as $copy)
    <td class="copy-cell {{ !$loop->last ? 'copy-divider' : '' }}">
        <div class="copy-content">
        @if (in_array($challan->status, ['paid', 'cancelled'], true))<div class="status-stamp {{ $challan->status }}"><span class="status-stamp-label">{{ strtoupper($challan->status) }}</span></div>@endif
        <div class="copy-title">1. {{ $copy }}</div>
        <table class="voucher-meta"><tr><td>Voucher No.</td><td class="voucher-number">{{ $challan->challan_no }}</td><td class="date-label">Dated: {{ $printedAt->format('d-m-Y') }}</td></tr></table>
        <table class="institute" role="presentation"><tr>
            <td class="logo-cell">@if($logo)<img class="logo" src="{{ $logo }}" alt="Institute Logo">@endif</td>
            <td class="institution-name">{{ $institution?->name ?: 'Institute' }}@if($institution?->address)<br><span class="institution-address">{{ $institution->address }}</span>@endif @if($institution?->phone)<br><span class="contact">{{ $institution->phone }}</span>@endif</td>
        </tr></table>
        <div class="bank-info">
            <div>Due Date: {{ $challan->due_date?->format('F j, Y') ?: '—' }}</div>
            <div>Account No.: {{ $bank?->account_number ?: '—' }}</div>
            <div class="bank-name">{{ $bank?->bank_name ?: '—' }}</div>
        </div>
        <table class="details">
            <tr><td class="label">Student's Name:</td><td>{{ $studentName }}</td></tr>
            <tr><td>Father's Name:</td><td>{{ $student?->father_name ?: '—' }}</td></tr>
            <tr><td>Residential Status:</td><td>—</td></tr>
            <tr><td>Student ID:</td><td>{{ $rollNumber }}</td></tr>
            <tr><td>Degree/ Course</td><td><strong>{{ $program }}</strong></td></tr>
            <tr><td>Class / Semester</td><td>—</td></tr>
            <tr><td>On Account of</td><td>Fee Payment</td></tr>
            <tr><td>Comments</td><td>{{ $challan->remarks ?: '—' }}</td></tr>
        </table>
        <table class="fees">
            <thead><tr><th>Fee</th><th class="amount">Amount (Rs.)</th></tr></thead>
            <tbody>
                @forelse($challan->items as $item)<tr><td>{{ $item->description }}</td><td class="amount">{{ number_format((float) $item->amount, 2) }}</td></tr>@empty<tr><td>—</td><td class="amount">—</td></tr>@endforelse
                @if((float) $challan->fine_amount > 0)<tr><td>Fine / Arrears</td><td class="amount">{{ number_format((float) $challan->fine_amount, 2) }}</td></tr>@endif
                <tr class="total"><th>TOTAL</th><th class="amount">{{ number_format((float) $challan->total_amount, 2) }}</th></tr>
            </tbody>
        </table>
        @if(!$isPdf || $includeFine)
        <div class="fine-block" @if(!$includeFine) style="display:none" @endif>
            <div class="fine-block-title">Late Payment Fine</div>
            <table class="fine-table"><tbody>
                <tr><td>Up to 10th of the month</td><td class="amount">Rs. 0</td></tr>
                <tr><td>11th to 15th</td><td class="amount">Rs. 500</td></tr>
                <tr><td>16th to 20th &amp; onward</td><td class="amount">Rs. 1,000</td></tr>
            </tbody></table>
        </div>
        @endif
        <div class="words">In words:<div class="words-line"></div><div class="words-line"></div></div>
        <div class="signature">Bankers Stamp &amp; Signature</div>
        <div class="note">Note: Fee once deposited is non Refundable/Non Transferable (CEO)</div>
        </div>
    </td>
@endforeach
</tr></table>
</div>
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
