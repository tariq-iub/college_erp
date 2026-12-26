@extends('layouts.app')
@section('title', 'Certificate')
@section('page-title', 'Certificates')

@section('content')
<div class="content">
    <x-page-header :title="$certificate->title ?? $certificate->type->name" :subtitle="$certificate->number ?? 'Request waiting for a decision'">
        <x-slot:actions>
            @if ($certificate->status === 'issued')<a href="{{ route('certificates.issued.print', $certificate) }}" target="_blank" class="btn btn-primary"><i class="ti ti-printer me-2" aria-hidden="true"></i>Print Certificate</a>@endif
            <a href="{{ route('certificates.issued.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Certificates</a>
        </x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    @if ($person)@include('certificates::person')@endif
    <section class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center gap-2"><h2 class="fs-17 mb-0">Certificate</h2><x-status-badge :active="$certificate->badge()" :label="$certificate::STATUSES[$certificate->status].($certificate->is_duplicate ? ' · Duplicate' : '')" /></div>
        <div class="card-body">
            @if ($body)<p class="mb-3">{!! nl2br(e($body)) !!}</p>@endif
            <div class="row g-3">@foreach (array_filter(['Purpose' => $certificate->purpose, 'Issued On' => $certificate->issued_on ? format_date($certificate->issued_on) : null, 'Reason' => $certificate->reason]) as $label => $value)<div class="col-md-4"><small class="text-muted d-block">{{ $label }}</small><span class="fw-bold">{{ $value }}</span></div>@endforeach</div>
            @if ($problems)<div class="alert alert-info mt-3 mb-0">This certificate cannot be issued yet. {{ implode(' ', $problems) }}</div>@endif
        </div>
        @if ($certificate->status === 'requested')
            <div class="card-footer d-flex flex-wrap justify-content-end gap-2">
                <form method="POST" action="{{ route('certificates.issued.reject', $certificate) }}" class="d-flex gap-2">@csrf<input name="reason" maxlength="255" class="form-control" placeholder="Reason for the student" aria-label="Reason for Rejection" required><button type="submit" class="btn btn-outline-danger">Reject</button></form>
                <form method="POST" action="{{ route('certificates.issued.issue', $certificate) }}">@csrf<button type="submit" class="btn btn-primary" @disabled($problems)>Issue Certificate</button></form>
            </div>
        @elseif ($certificate->status === 'issued')
            <div class="card-footer d-flex justify-content-end"><form method="POST" action="{{ route('certificates.issued.revoke', $certificate) }}" class="d-flex gap-2" data-confirm-delete="The certificate stays in the records as cancelled and cannot be printed again." data-confirm-title="Cancel Certificate?" data-confirm-button="Cancel Certificate">@csrf<input name="reason" maxlength="255" class="form-control" placeholder="Reason" aria-label="Reason for Cancellation" required><button type="submit" class="btn btn-outline-danger text-nowrap">Cancel Certificate</button></form></div>
        @endif
    </section>
</div>
@endsection
