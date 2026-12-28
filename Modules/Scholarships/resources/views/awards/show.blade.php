@extends('layouts.app')
@section('title', 'Scholarship')
@section('page-title', 'Scholarships')

@section('content')
<div class="content">
    <x-page-header :title="$person?->name ?? 'Student'" :subtitle="collect([$person?->roll, $person?->program])->filter()->join(' · ')">
        <x-slot:actions><a href="{{ route('scholarships.awards.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Scholarships</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <section class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center gap-2"><h2 class="fs-17 mb-0">{{ $award->type->name }}</h2><x-status-badge :active="$award->status === 'active'" :label="Str::title($award->status)" /></div>
        <div class="card-body"><div class="row g-3">@foreach (['Value' => $award->type::label($award->kind, $award->value).($award->kind === 'percent' ? ' of the semester bill' : ' per semester'), 'Semesters' => $award->semesters(), 'Note' => $award->note, 'Reason for Stopping' => $award->stop_reason] as $label => $value)<div class="col-md-3"><small class="text-muted d-block">{{ $label }}</small><span class="fw-bold">{{ $value ?? '—' }}</span></div>@endforeach</div></div>
        @if ($award->status === 'active')<div class="card-footer"><form method="POST" action="{{ route('scholarships.awards.stop', $award) }}" class="d-flex justify-content-end gap-2">@csrf<input name="reason" maxlength="255" class="form-control w-auto" placeholder="Reason" aria-label="Reason" required><button type="submit" class="btn btn-outline-danger">Stop Scholarship</button></form></div>@endif
    </section>
    <x-directory-table title="Posted Semesters" description="Stopping a scholarship does not take these back." :records="$award->postings" record-label="semester">
        <thead><tr><th scope="col">Semester</th><th scope="col">Amount</th><th scope="col">Posted On</th><th scope="col">Status</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($award->postings as $posting)
            <tr><td class="fw-bold">Semester {{ $posting->semester_number }}</td><td>{{ format_currency($posting->amount) }}</td><td>{{ format_date($posting->created_at) }}</td><td><x-status-badge :active="! $posting->reversed_at" :label="$posting->reversed_at ? 'Reversed' : 'Posted'" /><span class="d-block small text-muted">{{ $posting->reversal_reason }}</span></td>
                <td class="text-end">@if (! $posting->reversed_at && auth()->user()->canAccessRoute('scholarships.posting.reverse'))<form method="POST" action="{{ route('scholarships.posting.reverse', $posting) }}" class="d-flex justify-content-end gap-2" data-confirm-delete="Reverse this posting? The student owes the amount again." data-confirm-button="Reverse">@csrf<input name="reason" maxlength="255" class="form-control form-control-sm w-auto" placeholder="Reason" aria-label="Reason" required><button type="submit" class="btn btn-sm btn-outline-danger">Reverse</button></form>@endif</td></tr>
        @empty
            <x-directory-empty columns="5" title="Nothing Posted Yet" icon="ti-journal-off">Bill the semester first, then use Post Scholarships.</x-directory-empty>
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection
