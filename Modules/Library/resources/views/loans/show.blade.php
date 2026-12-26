@extends('layouts.app')
@section('title', 'Loan')
@section('page-title', 'Issue and Return')

@section('content')
@php($student = $loan->borrower_type === 'student')
<div class="content">
    <x-page-header :title="$loan->copy->book->title" :subtitle="'Accession number '.$loan->copy->accession_no">
        <x-slot:actions><a href="{{ route('library.loans.borrower', [$loan->borrower_type, $loan->borrower_id]) }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Borrower</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <section class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center gap-2"><h2 class="fs-17 mb-0">Loan</h2><x-status-badge :active="$loan->badge()" :label="$loan->label()" /></div>
        <div class="card-body"><div class="row g-3">@foreach (['Borrower' => $person?->name ?? 'Former '.$loan::BORROWERS[$loan->borrower_type], 'Issued On' => format_date($loan->issued_on), 'Due On' => format_date($loan->due_on), 'Renewals' => $loan->renewals, 'Closed On' => $loan->closed_on ? format_date($loan->closed_on) : null, 'Days Late' => $loan->outcome === 'lost' ? null : $loan->daysLate(), 'Charge' => $loan->charge ? format_currency($loan->charge).($loan->charge_reversed_at ? ' (Reversed)' : '') : null, 'Note' => $loan->note] as $label => $value)<div class="col-md-3"><small class="text-muted d-block">{{ $label }}</small><span class="fw-bold">{{ $value ?? '—' }}</span></div>@endforeach</div></div>
        @if (! $loan->closed_on && ! $loan->daysLate())<div class="card-footer text-end"><form method="POST" action="{{ route('library.loans.renew', $loan) }}">@csrf<button type="submit" class="btn btn-outline-primary">Renew</button></form></div>
        @elseif ($loan->ledger_posting_id && ! $loan->charge_reversed_at)<div class="card-footer"><form method="POST" action="{{ route('library.loans.reverse', $loan) }}" class="d-flex justify-content-end gap-2">@csrf<input name="reason" maxlength="100" class="form-control w-auto" placeholder="Reason" aria-label="Reason" required><button type="submit" class="btn btn-outline-danger">Reverse Charge</button></form></div>@endif
    </section>
    @if (! $loan->closed_on)
        @php($fine = $loan->fineToday())
        <form method="POST" action="{{ route('library.loans.close', $loan) }}" class="card mb-4">
            @csrf <input type="hidden" name="outcome" value="returned">
            <div class="card-header"><h2 class="fs-17 mb-1">Return Book</h2>@if ($fine)<p class="small text-muted mb-0">{{ $loan->daysLate() }} {{ Str::plural('day', $loan->daysLate()) }} late at {{ format_currency($loan->fine_per_day) }} a day. The fine goes to the student ledger.</p>@endif</div>
            @if ($fine)<div class="card-body"><div class="row g-3">
                <div class="col-md-4"><label class="form-label" for="fine">Late Fine</label><input type="number" id="fine" name="charge" min="0" max="{{ $fine }}" step="1" value="{{ $fine }}" class="form-control" required></div>
                <div class="col-md-8"><label class="form-label" for="fine_note">Reason for a Lower Fine</label><input id="fine_note" name="note" maxlength="200" class="form-control"></div>
            </div></div>@endif
            <div class="card-footer text-end"><button type="submit" class="btn btn-primary">Return Book</button></div>
        </form>
        <form method="POST" action="{{ route('library.loans.close', $loan) }}" class="card" data-confirm-delete="Mark this book as lost?" data-confirm-button="Mark as Lost">
            @csrf <input type="hidden" name="outcome" value="lost">
            <div class="card-header"><h2 class="fs-17 mb-1">Book Lost</h2><p class="small text-muted mb-0">{{ $student ? 'The charge goes to the student ledger.' : 'Recover the price from the employee through payroll.' }}</p></div>
            <div class="card-body"><div class="row g-3">
                @if ($student)<div class="col-md-4"><label class="form-label" for="charge">Charge</label><input type="number" id="charge" name="charge" min="0" step="1" value="{{ $loan->copy->price ?? 0 }}" class="form-control" required></div>@endif
                <div class="col-md-8"><label class="form-label" for="lost_note">Note</label><input id="lost_note" name="note" maxlength="200" class="form-control"></div>
            </div></div>
            <div class="card-footer text-end"><button type="submit" class="btn btn-outline-danger">Mark as Lost</button></div>
        </form>
    @endif
</div>
@endsection
