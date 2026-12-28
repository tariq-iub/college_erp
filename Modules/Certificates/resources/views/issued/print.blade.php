<!doctype html>
<html lang="en"><head><meta charset="utf-8"><title>{{ $certificate->title }}</title>
@include('partials.favicon')
<style>
@page { size: A4; margin: 18mm }
* { box-sizing: border-box }
body { margin: 0; color: #222; font-family: Georgia, "Times New Roman", serif; font-size: 13pt; line-height: 1.9 }
.toolbar { padding: 12px; background: #f4f6f9; margin-bottom: 16px }
.toolbar button { padding: 8px 12px; border: 1px solid #4149a0; background: #4149a0; color: #fff; cursor: pointer }
table { width: 100%; border-collapse: collapse; line-height: 1.4 }
.header .side { width: 20%; text-align: center }
.header img { max-width: 26mm; max-height: 26mm }
.header h1 { font-size: 20pt; margin: 0 }
.header .name { text-align: center; font-size: 11pt }
.meta { margin-top: 12mm; font-size: 11pt }
.meta td:last-child, .signature td:last-child { text-align: right }
h2 { text-align: center; text-transform: uppercase; letter-spacing: 1px; font-size: 18pt; margin: 14mm 0 10mm }
.duplicate { text-align: center; font-weight: bold; margin: -8mm 0 8mm }
.wording { text-align: justify }
.signature { margin-top: 35mm; font-size: 11pt }
.signature span { border-top: 1px solid #222; padding: 4px 20px 0 }
@media print { .toolbar { display: none !important } }
</style></head><body>
<div class="toolbar"><button type="button" onclick="window.print()">Print</button></div>
<table class="header"><tr><td class="side">@if ($logo)<img src="{{ $logo }}" alt="Institute Logo">@endif</td><td class="name"><h1>{{ $institution?->name ?: 'Institute' }}</h1><div>{{ $institution?->address }}</div><div>{{ $institution?->phone }} {{ $institution?->email }}</div></td><td class="side"></td></tr></table>
<table class="meta"><tr><td>No. {{ $certificate->number }}</td><td>Date: {{ format_date($certificate->issued_on) }}</td></tr></table>
<h2>{{ $certificate->title }}</h2>
@if ($certificate->is_duplicate)<div class="duplicate">DUPLICATE</div>@endif
<p class="wording">{!! nl2br(e($certificate->body)) !!}</p>
<table class="signature"><tr><td><span>Prepared By</span></td><td><span>Principal</span></td></tr></table>
</body></html>
