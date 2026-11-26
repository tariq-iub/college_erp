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
                    <th scope="col">Created</th>
                    <th scope="col" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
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
                                <span>{{ trim($student->first_name . ' ' . $student->last_name) }}</span>
                            </div>
                        </td>
                        <td>{{ $student->father_name }}</td>
                        <td>{{ $student->cnic }}</td>
                        <td>{{ $student->contact_no ?: '—' }}</td>
                        <td>
                            <x-status-badge :active="$student->status === 'active' ? true : ($student->status === 'draft' ? null : false)" :label="ucfirst($student->status)" />
                        </td>
                        <td>{{ $student->created_at?->format('d M Y') ?? '—' }}</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('students.test-marks', $student->id) }}" class="btn btn-sm btn-outline-success"
                                    title="Add / Edit Admission Test Marks">
                                   <i class="ti ti-file-text"></i>
                                </a>
                                <a href="{{ route('students.show', $student->id) }}" class="btn btn-sm btn-outline-info"
                                    title="View Details">
                                    <i class="ti ti-eye"></i>
                                </a>
                                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-outline-primary"
                                    title="Edit Student">
                                    <i class="ti ti-edit"></i>
                                </a>
                                <form action="{{ route('students.destroy', $student->id) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this student?');"
                                    class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Student">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <x-directory-empty columns="7" title="No Students Found" icon="ti-users-off">Create a student to begin
                        registration.</x-directory-empty>
                @endforelse
            </tbody>
        </x-directory-table>
    </div>
@endsection