<!doctype html>
<html lang="en"><head><meta charset="utf-8"><title>Payslip</title>
@unless ($isPdf) @include('partials.favicon') @endunless
<style>
@page { size: A4; margin: 14mm }
* { box-sizing: border-box }
body { margin: 0; color: #222; font-family: DejaVu Sans, sans-serif; font-size: 9.5pt; line-height: 1.4 }
.toolbar { padding: 12px; background: #f4f6f9; margin-bottom: 12px }
.toolbar button { padding: 8px 12px; border: 1px solid #4149a0; background: #4149a0; color: #fff; cursor: pointer }
table { width: 100%; border-collapse: collapse }
.header .side { width: 20%; text-align: center }
.header img { max-width: 22mm; max-height: 22mm }
.header h1 { font-size: 15pt; margin: 0 }
.header .name { text-align: center }
.heading { text-align: center; font-size: 13pt; font-weight: bold; border-top: 2px solid #222; border-bottom: 2px solid #222; padding: 5px; margin: 10px 0 }
.grid th, .grid td { border: 1px solid #999; padding: 5px 7px; text-align: left }
.grid th { background: #f4f6f9 }
.grid .number { text-align: right }
.net { font-size: 12pt; font-weight: bold }
.note { color: #555; font-size: 8pt; margin-top: 12px }
@media print { .toolbar { display: none !important } }
</style></head><body>
@unless ($isPdf)<div class="toolbar"><button type="button" onclick="window.print()">Print</button></div>@endunless
<table class="header"><tr><td class="side">@if ($logo)<img src="{{ $logo }}" alt="Institute Logo">@endif</td><td class="name"><h1>{{ $institution?->name ?: 'Institute' }}</h1><div>{{ $institution?->address }}</div></td><td class="side"></td></tr></table>
<div class="heading">Payslip for {{ $run->title() }}</div>
<table class="grid"><tr><th>Employee</th><td>{{ $payslip->name }}</td><th>Employee Code</th><td>{{ $payslip->code }}</td></tr><tr><th>Designation</th><td>{{ $payslip->designation ?? '—' }}</td><th>Paid On</th><td>{{ $payslip->payment ? format_date($payslip->payment->paid_on) : 'Not Paid Yet' }}</td></tr></table>
<br>
<table class="grid">
    <tr><th>Pay</th><th class="number">Amount</th></tr>
    <tr><td>Basic Salary</td><td class="number">{{ number_format($payslip->basic) }}</td></tr>
    @foreach ($payslip->itemsOf('allowance') as $item)<tr><td>{{ $item['name'] }}</td><td class="number">{{ number_format($item['amount']) }}</td></tr>@endforeach
    @if ($payslip->unpaid_amount)<tr><td>Less {{ $payslip->unpaid_days }} Unpaid {{ $payslip->unpaid_days == 1 ? 'Day' : 'Days' }}</td><td class="number">-{{ number_format($payslip->unpaid_amount) }}</td></tr>@endif
    <tr><th>Gross Pay</th><th class="number">{{ number_format($payslip->gross) }}</th></tr>
    @foreach ($payslip->itemsOf('deduction') as $item)<tr><td>{{ $item['name'] }}</td><td class="number">-{{ number_format($item['amount']) }}</td></tr>@endforeach
    <tr><th>Total Deductions</th><th class="number">-{{ number_format($payslip->deductions) }}</th></tr>
    <tr><th class="net">Net Pay</th><th class="net number">{{ format_currency($payslip->net) }}</th></tr>
</table>
@if ($payslip->remarks)<p>Remarks: {{ $payslip->remarks }}</p>@endif
<p class="note">Printed on {{ format_date(now()) }}.</p>
</body></html>
