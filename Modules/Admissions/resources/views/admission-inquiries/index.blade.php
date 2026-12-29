@extends('layouts.app')

@section('title', 'Admission Inquiries')
@section('page-title', 'Admission Inquiries')

@section('content')
    <div class="content">
        <x-page-header title="Admission Inquiries" subtitle="Track admission inquiries and their interested programs by academic session.">
            <x-slot:actions>
                <a href="{{ route('admission-inquiries.create') }}" class="btn btn-primary">
                    <i class="ti ti-plus me-2" aria-hidden="true"></i>Add Inquiry
                </a>
            </x-slot:actions>
        </x-page-header>

        @include('partials.alerts')

        <div class="card filter-card mb-4">
            <div class="card-header">
                <h2 class="fs-17 mb-1">Filter Admission Inquiries</h2>
                <p class="text-secondary small mb-0">Narrow the inquiry list by session or interested program.</p>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admission-inquiries.index') }}" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label for="search" class="form-label">Search</label>
                        <input id="search"
                               type="search"
                               name="search"
                               value="{{ $search }}"
                               class="form-control"
                               placeholder="Search name, father name, CNIC, or contact">
                    </div>
                    <div class="col-md-3">
                        <label for="session_id" class="form-label">Academic Session</label>
                        <select id="session_id" name="session_id" class="form-select">
                            <option value="">All Sessions</option>
                            @foreach ($sessions as $session)
                                <option value="{{ $session->id }}" @selected((string) $sessionId === (string) $session->id)>
                                    {{ $session->name }}@if ($session->code) ({{ $session->code }})@endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="program_id" class="form-label">Interested Program</label>
                        <select id="program_id" name="program_id" class="form-select">
                            <option value="">All Programs</option>
                            @foreach ($programs as $program)
                                <option value="{{ $program->id }}" @selected((string) $programId === (string) $program->id)>
                                    {{ $program->title }}@if ($program->code) ({{ $program->code }})@endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex flex-wrap justify-content-md-end gap-2 filter-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-filter me-2" aria-hidden="true"></i>Apply Filter
                        </button>
                        <a href="{{ route('admission-inquiries.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <x-directory-table title="Admission Inquiry Listing" :records="$inquiries" record-label="inquiry">
            <thead class="table-light">
                <tr>
                    <th scope="col">Student Name</th>
                    <th scope="col">Father Name</th>
                    <th scope="col">CNIC</th>
                    <th scope="col">Contact Number</th>
                    <th scope="col">Academic Session</th>
                    <th scope="col">Interested Programs</th>
                    <th scope="col" class="text-end">Created</th>
                    <th scope="col" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @php($canViewStudents = auth()->user()->canAccessRoute('students.show'))
                @forelse ($inquiries as $inquiry)
                    <tr>
                        <td class="fw-semibold">
                            <a href="{{ route('admission-inquiries.show', $inquiry) }}" class="text-decoration-none">
                                {{ $inquiry->student_name }}
                            </a>
                            @if ($inquiry->student_id)<div class="mt-1 fw-normal"><x-status-badge :active="true" label="Applied" /></div>@endif
                        </td>
                        <td>{{ $inquiry->father_name }}</td>
                        <td>{{ $inquiry->cnic }}</td>
                        <td>{{ $inquiry->contact_number }}</td>
                        <td>{{ $inquiry->session?->name ?? '—' }}</td>
                        <td>
                            @if ($inquiry->programs->isNotEmpty())
                                <ol class="mb-0 ps-3" style="list-style-type: decimal; list-style-position: inside;">
                                    @foreach ($inquiry->programs as $program)
                                        <li>{{ $program->title }}</li>
                                    @endforeach
                                </ol>
                            @else
                                <span class="text-secondary">—</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            @if ($inquiry->created_at)
                                <span class="d-block">{{ $inquiry->created_at->format(setting('date_format', 'd-m-Y')) }}</span>
                                <span class="text-secondary small">
                                    <i class="ti ti-clock me-1" aria-hidden="true"></i>{{ $inquiry->created_at->format(setting('time_format', 'H:i')) }}
                                </span>
                            @else
                                <span class="text-secondary">—</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="action-group">
                                @if (! $inquiry->student_id)
                                    <form method="POST" action="{{ route('admission-inquiries.apply', $inquiry) }}" data-confirm-restore="Add {{ $inquiry->student_name }} to the Students Directory using this inquiry?" data-confirm-title="Apply Inquiry" data-confirm-button="Apply">@csrf<button type="submit" class="action-btn action-success" title="Apply" aria-label="Apply"><i class="ti ti-user-plus" aria-hidden="true"></i></button></form>
                                @elseif ($inquiry->student && ! $inquiry->student->trashed() && $canViewStudents)
                                    <a href="{{ route('students.show', $inquiry->student_id) }}" class="action-btn" title="View Student" aria-label="View Student">
                                        <i class="ti ti-user-check" aria-hidden="true"></i>
                                    </a>
                                @endif
                                <a href="{{ route('admission-inquiries.show', $inquiry) }}" class="action-btn" title="View Inquiry" aria-label="View Admission Inquiry">
                                    <i class="ti ti-eye" aria-hidden="true"></i>
                                </a>
                                <a href="{{ route('admission-inquiries.edit', $inquiry) }}" class="action-btn" title="Edit Inquiry" aria-label="Edit Admission Inquiry">
                                    <i class="ti ti-edit" aria-hidden="true"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <x-directory-empty columns="8" title="No Admission Inquiries Found" icon="ti-list-search">
                        Adjust the filters or add a new admission inquiry.
                    </x-directory-empty>
                @endforelse
            </tbody>
        </x-directory-table>
    </div>
@endsection
