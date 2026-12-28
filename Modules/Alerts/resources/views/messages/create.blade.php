@extends('layouts.app')
@php($title = \Modules\Alerts\Models\AlertTemplate::KINDS[$kind].' Alert')
@section('title', $title)
@section('page-title', 'SMS and WhatsApp Alerts')

@section('content')
<div class="content">
    <x-page-header :title="$title" subtitle="Find the students, choose who gets the message, and prepare it. Sending is the next step.">
        <x-slot:actions><a href="{{ route('alerts.messages.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Alerts</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <form method="GET" class="card filter-card mb-4"><div class="card-body"><div class="row g-3 align-items-end">
        @if ($kind === 'results')
            <div class="col-md-9"><label class="form-label" for="exam_id">Published Exam</label><select id="exam_id" name="exam_id" class="form-select" required><option value="">Select Exam</option>@foreach ($exams as $exam)<option value="{{ $exam->id }}" @selected((int) ($filters['exam_id'] ?? 0) === $exam->id)>{{ $exam->title }} — {{ $programs->get($exam->session_program_id)?->program }}</option>@endforeach</select></div>
        @else
            <div class="col-md-6"><label class="form-label" for="program_id">Program</label><select id="program_id" name="program_id" class="form-select" @required($kind === 'attendance')><option value="">{{ $kind === 'attendance' ? 'Select Program' : 'All Programs' }}</option>@foreach ($programs as $program)<option value="{{ $program->id }}" @selected((int) ($filters['program_id'] ?? 0) === $program->id)>{{ $program->program }} — {{ $program->session }}</option>@endforeach</select></div>
            @if ($kind === 'attendance')<div class="col-md-3"><label class="form-label" for="below">Below (%)</label><input type="number" id="below" name="below" min="1" max="100" value="{{ $filters['below'] ?? 75 }}" class="form-control" required></div>
            @else<div class="col-md-3"><label class="form-label" for="minimum">Overdue at Least</label><input type="number" id="minimum" name="minimum" min="1" value="{{ $filters['minimum'] ?? '' }}" class="form-control" placeholder="Any Amount"></div>@endif
        @endif
        <div class="col-md-3"><label class="form-label" for="channel">Send By</label><select id="channel" name="channel" class="form-select">@foreach (\Modules\Alerts\Models\AlertBatch::CHANNELS as $value => $label)<option value="{{ $value }}" @selected($filters['channel'] === $value)>{{ $label }}</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label" for="contact">Send To</label><select id="contact" name="contact" class="form-select">@foreach (\Modules\Alerts\Models\AlertBatch::CONTACTS as $value => $label)<option value="{{ $value }}" @selected($filters['contact'] === $value)>{{ $label }}</option>@endforeach</select></div>
        <div class="col-md-4 filter-actions"><button type="submit" class="btn btn-outline-primary">Find Students</button></div>
    </div></div></form>
    @if ($shown)
        <form method="POST" action="{{ route('alerts.messages.store', $kind) }}" id="alert-form">@csrf @foreach ($filters as $name => $value)<input type="hidden" name="{{ $name }}" value="{{ $value }}">@endforeach</form>
        @if ($driver === 'test')<div class="alert alert-info">This channel is in test mode, so nothing will be sent. Add a provider in Alert Settings to send real messages.</div>@endif
        @if ($people->isNotEmpty())<section class="card mb-4"><div class="card-header"><h2 class="fs-17 mb-0">Example Message</h2></div><div class="card-body">{{ $template->render($people->first()->values) }}</div></section>@endif
        @if ($unreachable->isNotEmpty())<div class="alert alert-info">{{ $unreachable->count() }} without a usable mobile number: {{ $unreachable->take(10)->map(fn ($person) => $person->name.' ('.($person->number ?: 'none').')')->join(', ') }}{{ $unreachable->count() > 10 ? ', and others' : '' }}.</div>@endif
        <x-directory-table title="Students" description="Those who got this alert in the last 7 days are not selected." :records="$people" record-label="student">
            <thead><tr><th scope="col"><input type="checkbox" class="form-check-input" id="select-all" aria-label="Select All"></th><th scope="col">Student</th><th scope="col">Details</th><th scope="col">Mobile</th><th scope="col">Last Sent</th></tr></thead>
            <tbody>
            @forelse ($people as $id => $person)
                @php($sent = isset($last[$id]) ? \Illuminate\Support\Carbon::parse($last[$id]) : null)
                <tr><td><input form="alert-form" type="checkbox" class="form-check-input" data-row name="students[]" value="{{ $id }}" @checked(! $sent || $sent->lt(now()->subDays(7))) aria-label="Select {{ $person->name }}"></td>
                    <td><span class="fw-bold">{{ $person->name }}</span><span class="d-block small text-muted">{{ $person->roll ?? '—' }} · {{ $person->program }}</span></td><td>{{ $person->detail }}</td><td class="text-nowrap">{{ $person->phone }}</td><td>{{ $sent ? format_date($sent) : '—' }}</td></tr>
            @empty
                <x-directory-empty columns="5" title="No Students Need This Alert" icon="ti-circle-check" />
            @endforelse
            </tbody>
        </x-directory-table>
        @if ($people->isNotEmpty())<div class="d-flex justify-content-end align-items-center gap-3 mt-3">@if ($left)<span class="text-muted">{{ $left }} more are not shown. Narrow the search to reach them.</span>@endif<button type="submit" form="alert-form" class="btn btn-primary">Prepare Messages</button></div>@endif
    @endif
</div>
@endsection
@push('scripts')
<script>document.getElementById('select-all')?.addEventListener('change', event => document.querySelectorAll('[data-row]').forEach(box => box.checked = event.target.checked));</script>
@endpush
