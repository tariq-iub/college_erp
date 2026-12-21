@extends('layouts.app')
@section('title','My Fee Ledger')
@section('content')
<div class="content"><x-page-header title="My Fee Ledger" />
<div class="card mb-4"><div class="card-header"><h2 class="fs-17 mb-0">Financial Summary</h2></div><div class="card-body d-flex flex-wrap gap-4"><span>Total Billed: <strong>{{ format_currency($summary['billed']) }}</strong></span><span>Total Paid &amp; Discounts: <strong>{{ format_currency($summary['credited']) }}</strong></span><span>Net Pending Balance: <strong>{{ format_currency($summary['balance']) }}</strong></span></div></div>
<x-directory-table title="Ledger Statement" :records="$lines" record-label="entry"><thead><tr><th scope="col">Date</th><th scope="col">Entry #</th><th scope="col">Narration</th><th scope="col" class="text-end">Debit</th><th scope="col" class="text-end">Credit</th></tr></thead><tbody>@forelse($lines as $line)<tr><td>{{ $line->entry?->entry_date?->format(setting('date_format', 'd-m-Y')) }}</td><td>{{ $line->entry?->entry_number }}</td><td>{{ $line->entry?->narration }}</td><td class="text-end">{{ format_currency($line->debit) }}</td><td class="text-end">{{ format_currency($line->credit) }}</td></tr>@empty<x-directory-empty columns="5" title="No Ledger Entries Found" />@endforelse</tbody></x-directory-table></div>
@endsection
