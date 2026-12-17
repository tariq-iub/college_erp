@extends('layouts.app')

@section('title', 'Student Directory')
@section('page-title', 'Student Directory')

@section('content')
    <div class="content">
        <x-page-header title="Student Directory" :show-deleted="true">
            <x-slot:actions>
                <a href="{{ route('students.wizard.create') }}" class="btn btn-primary">
                    <i class="ti ti-user-plus me-2" aria-hidden="true"></i>Create Student
                </a>
            </x-slot:actions>
        </x-page-header>

        @include('partials.alerts')

        <x-directory-table title="Student List" :records="$students" record-label="student">
            <x-slot:tools>
                <x-directory-search :action="route('students.index')" placeholder="Search name, CNIC, or contact" />
            </x-slot:tools>
            <thead>
                <tr>
                    <th scope="col">Student</th>
                    <th scope="col">Father Name</th>
                    <th scope="col">CNIC / B-Form</th>
                    <th scope="col">Contact</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Created</th>
                    <th scope="col" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr @class(['table-light' => $student->trashed()])>
                        <td class="fw-semibold text-gray-9">
                            <div class="d-flex align-items-center gap-2">
                                @if($student->getFirstMediaUrl())
                                    <img src="{{ $student->getFirstMediaUrl() }}" alt="" class="rounded-circle"
                                        style="width:34px;height:34px;object-fit:cover;">
                                @else
                                    <span
                                        class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center text-secondary"
                                        style="width:34px;height:34px;">
                                        <i class="ti ti-user"></i>
                                    </span>
                                @endif
                                @if($student->trashed())
                                    <span>{{ trim($student->first_name . ' ' . $student->last_name) }}</span>
                                @else
                                    <a class="student-name-link" href="{{ route('students.show', $student->id) }}">{{ trim($student->first_name . ' ' . $student->last_name) }}</a>
                                @endif
                            </div>
                        </td>
                        <td>{{ $student->father_name }}</td>
                        <td>{{ $student->cnic }}</td>
                        <td>{{ $student->contact_no ?: '—' }}</td>
                        <td>
                            @if ($student->trashed()) <x-status-badge label="Deleted" /> @else <x-status-badge :active="$student->status === 'active' ? true : ($student->status === 'draft' ? null : false)" :label="ucfirst($student->status)" /> @endif
                        </td>
                        <td class="text-end text-nowrap">{{ $student->created_at?->format('d M Y') ?? '—' }}</td>
                        <td class="text-end">
                            <div class="action-group">
                                @if ($student->trashed())
                                    <form method="POST" action="{{ route('students.restore', $student->id) }}" data-confirm-restore="Restore this student?">@csrf<button type="submit" class="action-btn action-success" title="Restore Student" aria-label="Restore Student"><i class="ti ti-restore" aria-hidden="true"></i></button></form>
                                @else
                                <div class="dropdown">
                                    <button type="button" class="action-btn" data-bs-toggle="dropdown" data-bs-config='{"popperConfig":{"strategy":"fixed"}}' aria-expanded="false" title="Student Records" aria-label="Student Records for {{ trim($student->first_name . ' ' . $student->last_name) }}"><i class="ti ti-dots" aria-hidden="true"></i></button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="{{ route('students.documents.index', $student->id) }}"><i class="ti ti-folder me-2" aria-hidden="true"></i>Student Documents</a></li>
                                        <li><a class="dropdown-item" href="{{ route('students.test-marks', $student->id) }}"><i class="ti ti-clipboard-text me-2" aria-hidden="true"></i>Admission Tests</a></li>
                                        @if (!$student->user_id)
                                            <li><a class="dropdown-item" href="#student-portal-login-{{ $student->id }}" data-bs-toggle="modal" data-bs-target="#student-portal-login-{{ $student->id }}"><i class="ti ti-user-plus me-2" aria-hidden="true"></i>Create Login</a></li>
                                        @endif
                                    </ul>
                                </div>
                                <a href="{{ route('students.show', $student->id) }}" class="action-btn"
                                    title="View Student" aria-label="View {{ trim($student->first_name . ' ' . $student->last_name) }}">
                                    <i class="ti ti-eye" aria-hidden="true"></i>
                                </a>
                                <a href="{{ route('students.edit', $student->id) }}" class="action-btn"
                                    title="Edit Student" aria-label="Edit {{ trim($student->first_name . ' ' . $student->last_name) }}">
                                    <i class="ti ti-edit" aria-hidden="true"></i>
                                </a>
                                <form action="{{ route('students.destroy', $student->id) }}" method="POST"
                                    data-confirm-delete="Are you sure you want to delete this student?"
                                    class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn action-danger" title="Delete Student" aria-label="Delete {{ trim($student->first_name . ' ' . $student->last_name) }}">
                                        <i class="ti ti-trash" aria-hidden="true"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <x-directory-empty columns="7" title="No Students Found" icon="ti-users-off">Create a student to begin
                        registration.</x-directory-empty>
                @endforelse
            </tbody>
        </x-directory-table>
        @foreach ($students as $student)
            @if (!$student->trashed() && !$student->user_id)
                @include('admissions::students.partials.portal-login-modal', ['student' => $student])
            @endif
        @endforeach
    </div>
@endsection

@if ($errors->any() && old('_portal_student'))
    @push('scripts')
        <script>document.addEventListener('DOMContentLoaded', () => { const modal = document.getElementById(@json('student-portal-login-'.old('_portal_student'))); if (modal) bootstrap.Modal.getOrCreateInstance(modal).show(); });</script>
    @endpush
@endif
