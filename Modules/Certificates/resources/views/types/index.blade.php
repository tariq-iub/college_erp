@extends('layouts.app')
@section('title', 'Certificate Types')
@section('page-title', 'Certificate Types')

@section('content')
<div class="content">
    <x-page-header title="Certificate Types" subtitle="The wording and requirements of each certificate.">
        <x-slot:actions><a href="{{ route('certificates.types.create') }}" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Add Certificate Type</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <x-directory-table title="Certificate Type Directory" :records="$types" record-label="type" class="mb-4">
        <thead><tr><th scope="col">Name</th><th scope="col">Needs</th><th scope="col">Students Can Request</th><th scope="col">Status</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($types as $type)
            <tr><td class="fw-bold">{{ $type->name }}</td><td>{{ collect(['Completed Program' => $type->needs_completion, 'No Overdue Fees' => $type->needs_fee_clearance && ! $type->needs_full_clearance, 'Full Clearance' => $type->needs_full_clearance])->filter()->keys()->join(', ') ?: '—' }}</td><td>{{ $type->student_can_request ? 'Yes' : 'No' }}</td><td><x-status-badge :active="$type->is_active" /></td>
                <td class="text-end"><div class="action-group"><a href="{{ route('certificates.types.edit', $type) }}" class="action-btn" title="Edit Certificate Type" aria-label="Edit Certificate Type"><i class="ti ti-edit" aria-hidden="true"></i></a></div></td></tr>
        @empty
            <x-directory-empty columns="5" title="No Certificate Types" icon="ti-certificate-off" />
        @endforelse
        </tbody>
    </x-directory-table>
    <x-directory-table title="Clearance Departments" description="Each active department must clear a student before a certificate that needs full clearance." :records="$departments" record-label="department" class="mb-4">
        <thead><tr><th scope="col">Name</th><th scope="col">Status</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>@foreach ($departments as $department)<tr><td class="fw-bold">{{ $department->name }}</td><td><x-status-badge :active="$department->is_active" /></td><td class="text-end"><form method="POST" action="{{ route('certificates.types.departments.toggle', $department) }}">@csrf @method('PATCH')<button type="submit" class="btn btn-sm btn-outline-secondary">{{ $department->is_active ? 'Deactivate' : 'Activate' }}</button></form></td></tr>@endforeach</tbody>
    </x-directory-table>
    <form method="POST" action="{{ route('certificates.types.departments.store') }}" class="card">
        @csrf
        <div class="card-header"><h2 class="fs-17 mb-0">Add Clearance Department</h2></div>
        <div class="card-body"><label class="form-label" for="department">Name <span class="text-danger">*</span></label><input id="department" name="department" maxlength="100" value="{{ old('department') }}" class="form-control @error('department') is-invalid @enderror" required></div>
        <div class="card-footer text-end"><button type="submit" class="btn btn-outline-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Add Department</button></div>
    </form>
</div>
@endsection
