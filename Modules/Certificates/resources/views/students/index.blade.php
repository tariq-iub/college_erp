@extends('layouts.app')
@section('title', 'Clearance and ID Cards')
@section('page-title', 'Clearance and ID Cards')

@section('content')
<div class="content">
    <x-page-header title="Clearance and ID Cards" subtitle="Find a student to record clearance, issue a certificate, or print an identity card.">
        @if (isset($programs[(int) ($filters['program_id'] ?? 0)]))<x-slot:actions><a href="{{ route('certificates.students.program-cards', $filters['program_id']) }}" target="_blank" class="btn btn-outline-primary"><i class="ti ti-printer me-2" aria-hidden="true"></i>Print ID Cards of This Program</a></x-slot:actions> @endif
    </x-page-header>
    @include('partials.alerts')
    <x-directory-table title="Student Directory" :records="$people" record-label="student">
        <x-slot:tools><x-directory-search :action="route('certificates.students.index')" placeholder="Name, CNIC, or roll number"><label for="program_id" class="visually-hidden">Program</label><select id="program_id" name="program_id" class="form-select w-auto"><option value="">All Programs</option>@foreach ($programs as $program)<option value="{{ $program->id }}" @selected((int) ($filters['program_id'] ?? 0) === $program->id)>{{ $program->program }} — {{ $program->session }}</option>@endforeach</select></x-directory-search></x-slot:tools>
        <thead><tr><th scope="col">Student</th><th scope="col">Program</th><th scope="col">Status</th><th scope="col">Departments Cleared</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($people as $id => $person)
            <tr>
                <td><span class="fw-bold">{{ $person->student?->name ?? '—' }}</span><span class="d-block small text-muted">{{ $person->registration->college_roll_number ?? '—' }}</span></td>
                <td>{{ $person->program?->program }}<span class="d-block small text-muted">{{ $person->program?->session }}</span></td><td>{{ Str::title($person->registration->status) }}</td><td>{{ $cleared[$person->registration->id] ?? 0 }} of {{ $departments }}</td>
                <td class="text-end"><div class="action-group">
                    <a href="{{ route('certificates.students.show', $person->registration->id) }}" class="action-btn" title="Open Clearance" aria-label="Open Clearance"><i class="ti ti-checklist" aria-hidden="true"></i></a>
                    @if (auth()->user()->canAccessRoute('certificates.issued.create'))<a href="{{ route('certificates.issued.create', $person->registration->id) }}" class="action-btn" title="Issue Certificate" aria-label="Issue Certificate"><i class="ti ti-certificate" aria-hidden="true"></i></a>@endif
                    @if ($person->registration->status === 'active')<a href="{{ route('certificates.students.card', $person->registration->id) }}" target="_blank" class="action-btn" title="Print ID Card" aria-label="Print ID Card"><i class="ti ti-id" aria-hidden="true"></i></a>@endif
                </div></td>
            </tr>
        @empty
            <x-directory-empty columns="5" title="No Students Found" icon="ti-users-off" />
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection
