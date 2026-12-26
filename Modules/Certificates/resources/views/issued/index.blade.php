@extends('layouts.app')
@section('title', 'Certificates')
@section('page-title', 'Certificates')

@section('content')
<div class="content">
    <x-page-header title="Certificates" subtitle="Requests from students and certificates issued by the office.">
        @if (auth()->user()->canAccessRoute('certificates.students.index'))<x-slot:actions><a href="{{ route('certificates.students.index') }}" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Issue Certificate</a></x-slot:actions> @endif
    </x-page-header>
    @include('partials.alerts')
    <x-directory-table title="Certificate Directory" :records="$certificates" record-label="certificate">
        <x-slot:tools><x-directory-search :action="route('certificates.issued.index')" placeholder="Name, CNIC, or certificate number"><label for="status" class="visually-hidden">Status</label><select id="status" name="status" class="form-select w-auto"><option value="">All Statuses</option>@foreach (\Modules\Certificates\Models\Certificate::STATUSES as $value => $label)<option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>@endforeach</select></x-directory-search></x-slot:tools>
        <thead><tr><th scope="col">Student</th><th scope="col">Certificate</th><th scope="col">Purpose</th><th scope="col">Status</th><th scope="col" class="text-end">Created</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($certificates as $certificate)
            @php($person = $people[$certificate->registration_id] ?? null)
            <tr>
                <td><span class="fw-bold">{{ $person?->student?->name ?? '—' }}</span><span class="d-block small text-muted">{{ $person?->registration->college_roll_number }}</span></td>
                <td>{{ $certificate->title ?? $certificate->type->name }}<span class="d-block small text-muted">{{ $certificate->number }}</span></td><td>{{ Str::limit($certificate->purpose, 40) ?: '—' }}</td>
                <td><x-status-badge :active="$certificate->badge()" :label="$certificate::STATUSES[$certificate->status]" /></td>
                <td class="text-end text-nowrap">{{ format_date($certificate->created_at) }}<span class="d-block small text-muted">{{ format_time($certificate->created_at) }}</span></td>
                <td class="text-end"><div class="action-group"><a href="{{ route('certificates.issued.show', $certificate) }}" class="action-btn" title="View Certificate" aria-label="View Certificate"><i class="ti ti-eye" aria-hidden="true"></i></a></div></td>
            </tr>
        @empty
            <x-directory-empty columns="6" title="No Certificates Found" icon="ti-certificate-off" />
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection
