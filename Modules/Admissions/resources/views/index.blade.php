@extends('layouts.app')

@section('title', 'Students')
@section('page-title', 'Students')

@section('content')
<div class="content">
    <x-page-header title="Students">
        <x-slot:actions>
            <a href="{{ route('students.wizard.create') }}" class="btn btn-primary">
                <i class="ti ti-user-plus me-2" aria-hidden="true"></i>Create Student
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    <x-directory-table title="Student Directory" :records="$students" record-label="student">
        <thead>
            <tr>
                <th scope="col">Student</th>
                <th scope="col">Father Name</th>
                <th scope="col">CNIC / B-Form</th>
                <th scope="col">Contact</th>
                <th scope="col">Status</th>
                <th scope="col" class="text-end">Created</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $student)
                <tr>
                    <td class="fw-semibold text-gray-9">{{ trim($student->first_name . ' ' . $student->last_name) }}</td>
                    <td>{{ $student->father_name }}</td>
                    <td>{{ $student->cnic }}</td>
                    <td>{{ $student->contact_no ?: '—' }}</td>
                    <td><x-status-badge :active="$student->status === 'active' ? true : ($student->status === 'draft' ? null : false)" :label="ucfirst($student->status)" /></td>
                    <td class="text-end text-nowrap">{{ $student->created_at?->format(setting('date_format', 'd-m-Y')) ?? '—' }}</td>
                </tr>
            @empty
                <x-directory-empty columns="6" title="No Students Found" icon="ti-users-off">Create a student to begin registration.</x-directory-empty>
            @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection
