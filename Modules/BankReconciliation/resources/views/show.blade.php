@extends('layouts.app')
@section('title', 'Bank Statement')
@section('page-title', 'Bank Reconciliation')

@section('content')
@php
    $open = $statement->closed_at === null;
    $todo = $statement->lines->filter(fn ($line) => $line->matches->isEmpty() && $line->note === null);
    $noted = $statement->lines->filter(fn ($line) => $line->matches->isEmpty() && $line->note !== null)->sum('amount');
    $in = $outstanding->where('amount', '>', 0)->sum('amount');
    $out = $outstanding->where('amount', '<', 0)->sum('amount');
@endphp
<div class="content">
    <x-page-header :title="$bank" :subtitle="'Statement from '.format_date($statement->starts_on).' to '.format_date($statement->ends_on)">
        <x-slot:actions><a href="{{ route('bank-reconciliation.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Bank Reconciliation</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')

    <section class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center gap-2"><h2 class="fs-17 mb-0">Summary</h2><x-status-badge :active="$open ? null : true" :label="$open ? 'Open' : 'Reconciled'" /></div>
        <div class="card-body p-0"><table class="table mb-0" aria-label="Summary"><tbody>
            @foreach ([['Closing Balance on the Statement', $statement->closing_balance], ['Add Deposits Recorded in Finance but Not Yet on a Statement', $in], ['Less Payments Recorded in Finance but Not Yet on a Statement', $out], ['Remove Lines Explained by a Note or Not Matched Yet', -($noted + $todo->sum('amount'))]] as [$label, $amount])<tr><td>{{ $label }}</td><td class="text-end">{{ format_currency($amount) }}</td></tr>@endforeach
            <tr><td class="fw-bold">Adjusted Bank Balance</td><td class="text-end fw-bold">{{ format_currency($statement->closing_balance + $in + $out - $noted - $todo->sum('amount')) }}</td></tr>
        </tbody></table></div>
        <div class="card-footer d-flex flex-wrap justify-content-end align-items-center gap-2">
            @if ($open)
                @if ($difference != 0)<span class="text-danger me-auto">Opening balance and lines differ from the closing balance by {{ format_currency($difference) }}.</span>@endif
                @if ($statement->lines->every(fn ($line) => $line->matches->isEmpty()))<form method="POST" action="{{ route('bank-reconciliation.destroy', $statement) }}" data-confirm-delete="Delete this statement and its lines? This cannot be undone." data-confirm-title="Delete Statement?" data-confirm-button="Delete Statement">@csrf @method('DELETE')<button type="submit" class="btn btn-outline-danger">Delete Statement</button></form>@endif
                @if ($todo->isNotEmpty())<form method="POST" action="{{ route('bank-reconciliation.auto-match', $statement) }}">@csrf<button type="submit" class="btn btn-outline-primary">Match Automatically</button></form>@endif
                <form method="POST" action="{{ route('bank-reconciliation.close', $statement) }}">@csrf<button type="submit" class="btn btn-primary" @disabled($todo->isNotEmpty() || $difference != 0)><i class="ti ti-lock me-2" aria-hidden="true"></i>Close Statement</button></form>
            @else
                <form method="POST" action="{{ route('bank-reconciliation.reopen', $statement) }}" class="d-flex gap-2">@csrf<input name="reason" maxlength="255" class="form-control" placeholder="Reason" aria-label="Reason for Reopening" required><button type="submit" class="btn btn-outline-danger text-nowrap">Reopen Statement</button></form>
            @endif
        </div>
    </section>

    @if ($open && $statement->lines->isEmpty())
        <form method="POST" action="{{ route('bank-reconciliation.import', $statement) }}" enctype="multipart/form-data" class="card mb-4">
            @csrf
            <div class="card-header"><h2 class="fs-17 mb-0">Import Statement Lines</h2></div>
            <div class="card-body"><label class="form-label" for="file">Statement File <span class="text-danger">*</span></label><input type="file" id="file" name="file" accept=".csv" class="form-control @error('file') is-invalid @enderror" required><div class="form-text">CSV, up to 2 MB, with the headings Date, Description, Reference, Debit, and Credit.</div></div>
            <div class="card-footer d-flex justify-content-end gap-2"><a href="{{ route('bank-reconciliation.format') }}" class="btn btn-outline-primary"><i class="ti ti-download me-2" aria-hidden="true"></i>Download Sample</a><button type="submit" class="btn btn-primary"><i class="ti ti-upload me-2" aria-hidden="true"></i>Import Lines</button></div>
        </form>
    @endif

    <x-directory-table title="Statement Lines" :records="$statement->lines" record-label="line" class="mb-4">
        @if ($open && $statement->lines->contains(fn ($line) => $line->matches->isEmpty()))<x-slot:tools><form method="POST" action="{{ route('bank-reconciliation.lines.clear', $statement) }}" data-confirm-delete="Remove every line that is not matched?">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-outline-danger">Remove Unmatched Lines</button></form></x-slot:tools> @endif
        <thead><tr><th scope="col">Date</th><th scope="col">Description</th><th scope="col" class="text-end">Amount</th><th scope="col">Matched To</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($statement->lines as $line)
            <tr>
                <td class="text-nowrap">{{ format_date($line->date) }}</td><td>{{ $line->description }}<span class="d-block small text-muted">{{ $line->reference }}</span></td><td class="text-end fw-bold">{{ number_format($line->amount, 2) }}</td>
                <td>@if ($line->matches->isNotEmpty())@foreach ($line->matches as $match)<span class="d-block">{{ $matched[$match->transaction_key]->description ?? 'Transaction' }}</span>@endforeach @elseif ($line->note)<span class="text-muted">Note: {{ $line->note }}</span>@else<x-status-badge label="Not Matched" />@endif</td>
                <td class="text-end"><div class="action-group">
                    @if ($open && $line->matches->isNotEmpty())
                        <form method="POST" action="{{ route('bank-reconciliation.lines.unmatch', [$statement, $line]) }}" data-confirm-delete="{{ $line->matches->contains('posted_here', true) ? 'Remove this match and reverse the ledger entry that was posted from it?' : 'Remove this match?' }}">@csrf @method('DELETE')<button type="submit" class="action-btn action-danger" title="Remove Match" aria-label="Remove Match"><i class="ti ti-unlink" aria-hidden="true"></i></button></form>
                    @elseif ($open)
                        <button type="button" class="action-btn" data-bs-toggle="collapse" data-bs-target="#line-{{ $line->id }}" aria-expanded="false" title="Match or Explain" aria-label="Match or Explain"><i class="ti ti-link" aria-hidden="true"></i></button>
                        <form method="POST" action="{{ route('bank-reconciliation.lines.destroy', [$statement, $line]) }}" data-confirm-delete="Remove this line?">@csrf @method('DELETE')<button type="submit" class="action-btn action-danger" title="Remove Line" aria-label="Remove Line"><i class="ti ti-trash" aria-hidden="true"></i></button></form>
                    @endif
                </div></td>
            </tr>
            @if ($open && $line->matches->isEmpty())
                @php($options = $available->filter(fn ($transaction) => $transaction->amount > 0 === $line->amount > 0)->sortBy(fn ($transaction) => [abs($transaction->amount - $line->amount) > 0.001, abs(strtotime($transaction->date) - $line->date->timestamp)])->take(50))
                <tr class="collapse" id="line-{{ $line->id }}"><td colspan="5">
                    <div class="row g-4">
                        <form method="POST" action="{{ route('bank-reconciliation.lines.match', [$statement, $line]) }}" class="col-lg-7">
                            @csrf
                            <h3 class="fs-15">Match to Finance</h3>
                            <div style="max-height: 220px; overflow-y: auto">
                            @forelse ($options as $transaction)<div class="form-check"><input type="checkbox" class="form-check-input" id="m-{{ $line->id }}-{{ $transaction->key }}" name="keys[]" value="{{ $transaction->key }}"><label class="form-check-label text-body" for="m-{{ $line->id }}-{{ $transaction->key }}">{{ format_date($transaction->date) }} · {{ $transaction->description }}{{ $transaction->reference ? ' · '.$transaction->reference : '' }} · <strong class="text-body">{{ number_format($transaction->amount) }}</strong></label></div>@empty<p class="text-muted mb-0">Finance has no unmatched transactions like this one.</p>@endforelse
                            </div>
                            @if ($options->isNotEmpty())<button type="submit" class="btn btn-primary btn-sm mt-2">Match Selected</button>@endif
                        </form>
                        <div class="col-lg-5">
                            <h3 class="fs-15">Not in Finance?</h3>
                            <form method="POST" action="{{ route('bank-reconciliation.lines.post', [$statement, $line]) }}" class="mb-3">@csrf<button type="submit" class="btn btn-outline-primary btn-sm">{{ $line->amount < 0 ? 'Post as Bank Charge' : 'Post as Bank Profit' }}</button></form>
                            <form method="POST" action="{{ route('bank-reconciliation.lines.note', [$statement, $line]) }}" class="d-flex gap-2">@csrf @method('PUT')<input name="note" maxlength="255" value="{{ $line->note }}" class="form-control" placeholder="Note explaining this line" aria-label="Note"><button type="submit" class="btn btn-outline-secondary btn-sm text-nowrap">Save Note</button></form>
                        </div>
                    </div>
                </td></tr>
            @endif
        @empty
            <x-directory-empty columns="5" title="No Lines Yet" icon="ti-list" />
        @endforelse
        </tbody>
    </x-directory-table>

    @if ($open)
        <form method="POST" action="{{ route('bank-reconciliation.lines.store', $statement) }}" class="card mb-4">
            @csrf
            <div class="card-header"><h2 class="fs-17 mb-0">Add Line</h2></div>
            <div class="card-body"><div class="row g-3">
                <div class="col-md-2"><label class="form-label" for="date">Date <span class="text-danger">*</span></label><input type="date" id="date" name="date" min="{{ $statement->starts_on->toDateString() }}" max="{{ $statement->ends_on->toDateString() }}" value="{{ old('date', $statement->ends_on->toDateString()) }}" class="form-control" required></div>
                <div class="col-md-4"><label class="form-label" for="description">Description <span class="text-danger">*</span></label><input id="description" name="description" maxlength="255" value="{{ old('description') }}" class="form-control" required></div>
                <div class="col-md-2"><label class="form-label" for="reference">Reference</label><input id="reference" name="reference" maxlength="100" value="{{ old('reference') }}" class="form-control"></div>
                <div class="col-md-2"><label class="form-label" for="direction">Type <span class="text-danger">*</span></label><select id="direction" name="direction" class="form-select"><option value="in">Money In</option><option value="out" @selected(old('direction') === 'out')>Money Out</option></select></div>
                <div class="col-md-2"><label class="form-label" for="amount">Amount <span class="text-danger">*</span></label><input type="number" id="amount" name="amount" min="0.01" step="0.01" value="{{ old('amount') }}" class="form-control" required></div>
            </div></div>
            <div class="card-footer text-end"><button type="submit" class="btn btn-outline-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Add Line</button></div>
        </form>
    @endif

    <x-directory-table title="Not Yet on a Statement" description="Recorded in Finance by the last day of this statement, but not matched to a statement line." :records="$outstanding" record-label="transaction">
        <thead><tr><th scope="col">Date</th><th scope="col">Transaction</th><th scope="col">Reference</th><th scope="col" class="text-end">Amount</th></tr></thead>
        <tbody>
        @forelse ($outstanding as $transaction)<tr><td class="text-nowrap">{{ format_date($transaction->date) }}</td><td>{{ $transaction->description }}</td><td>{{ $transaction->reference ?? '—' }}</td><td class="text-end fw-bold">{{ number_format($transaction->amount) }}</td></tr>@empty<x-directory-empty columns="4" title="Everything Is Matched" icon="ti-circle-check" />@endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection
