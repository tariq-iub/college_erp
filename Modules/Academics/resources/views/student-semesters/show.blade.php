@extends('layouts.app')
@section('title', 'Manage Semesters')
@section('page-title', 'Semester Enrollment')

@section('content')
<div class="content">
    <x-page-header :title="$sessionProgram->program?->title ?? 'Program'" :subtitle="collect([$sessionProgram->academicSession?->name, $sessionProgram->university?->name])->filter()->join(' · ')">
        <x-slot:actions>
            <a href="{{ route('student-semesters.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Programs</a>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    <div class="card filter-card mb-4">
        <div class="card-header"><h2 class="fs-17 mb-0">Filter Students</h2></div>
        <div class="card-body">
            <form method="GET" action="{{ route('student-semesters.show', $sessionProgram) }}" class="row g-3 align-items-end">
                <div class="col-md-6 col-xl-3">
                    <label for="search" class="form-label">Search</label>
                    <input id="search" type="search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Name or College Roll Number">
                </div>
                <div class="col-md-6 col-xl-3">
                    <label for="semester" class="form-label">Semester</label>
                    <select id="semester" name="semester" class="form-select">
                        <option value="">All Semesters</option>
                        <option value="0" @selected(($filters['semester'] ?? '') === '0')>Not Started</option>
                        @for ($number = 1; $number <= $semesterLimit; $number++)<option value="{{ $number }}" @selected((int) ($filters['semester'] ?? 0) === $number)>Semester {{ $number }}</option>@endfor
                    </select>
                </div>
                <div class="col-md-6 col-xl-3">
                    <label for="filter_section" class="form-label">Section</label>
                    <select id="filter_section" name="section_id" class="form-select">
                        <option value="">All Sections</option>
                        <option value="0" @selected(($filters['section_id'] ?? '') === '0')>No Section</option>
                        @foreach ($sections as $section)<option value="{{ $section->id }}" @selected((int) ($filters['section_id'] ?? 0) === $section->id)>{{ $section->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6 col-xl-3 d-flex justify-content-xl-end gap-2 filter-actions">
                    <button type="submit" class="btn btn-primary"><i class="ti ti-filter me-2" aria-hidden="true"></i>Apply Filter</button>
                    <a href="{{ route('student-semesters.show', $sessionProgram) }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <form method="POST" id="semester-action" action="{{ route('student-semesters.apply', $sessionProgram) }}" class="card mb-4">
        @csrf
        <div class="card-header d-flex justify-content-between align-items-center gap-2">
            <h2 class="fs-17 mb-0">Update Selected Students</h2>
            <span class="meta-chip" id="selected-count" aria-live="polite">0 Selected</span>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6 col-xl-3">
                    <label class="form-label" for="action">Action</label>
                    <select id="action" name="action" class="form-select">
                        @foreach (\Modules\Academics\Http\Controllers\StudentSemesterController::ACTIONS as $value => $label)
                            <option value="{{ $value }}" @selected(old('action') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 col-xl-3" data-actions="start">
                    <label class="form-label" for="semester_number">Semester</label>
                    <select id="semester_number" name="semester_number" class="form-select">
                        @for ($number = 1; $number <= $semesterLimit; $number++)<option value="{{ $number }}" @selected((int) old('semester_number', 1) === $number)>Semester {{ $number }}</option>@endfor
                    </select>
                </div>
                <div class="col-md-6 col-xl-3" data-actions="start section">
                    <label class="form-label" for="section_id">Section</label>
                    <select id="section_id" name="section_id" class="form-select">
                        <option value="">No Section</option>
                        @foreach ($sections as $section)<option value="{{ $section->id }}" @selected((int) old('section_id') === $section->id)>{{ $section->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6 col-xl-3" data-actions="start promote repeat">
                    <label class="form-label" for="date">Start Date</label>
                    <input type="date" id="date" name="date" value="{{ old('date', today()->toDateString()) }}" class="form-control" required>
                </div>
                <div class="col-md-6" data-actions="courses">
                    <label class="form-label" for="course_id">Course</label>
                    <select id="course_id" name="course_id" class="form-select">
                        <option value="">All Mandatory Courses of the Student's Semester</option>
                        @foreach ($planCourses as $item)<option value="{{ $item->course_id }}" @selected((int) old('course_id') === $item->course_id)>{{ $item->course->course_code }} — {{ $item->course->title }} (Semester {{ $item->semester_number }}{{ $item->is_mandatory ? '' : ', Optional' }})</option>@endforeach
                    </select>
                </div>
            </div>
            <p class="form-text mb-0" data-actions="start">Use this once for each student. For a student who is already studying, choose the semester they are in now. Mandatory study plan courses are registered automatically.</p>
            <p class="form-text mb-0" data-actions="promote">Each student moves to their next semester with the same section, and its mandatory courses are registered. Results are not checked yet, and students with unpaid fees are refused or reported according to the fee clearance policy. Students in the final semester are marked as having completed it.</p>
            <p class="form-text mb-0" data-actions="repeat">The current attempt stays in the student's history, and the same semester starts again.</p>
        </div>
        <div class="card-footer text-end"><button type="submit" class="btn btn-primary" id="apply-action" disabled>Apply to Selected</button></div>
    </form>

    <x-directory-table title="Students" :records="$students" record-label="student">
        <thead>
        <tr>
            <th scope="col"><input type="checkbox" class="form-check-input" id="select-all" aria-label="Select All Students"></th>
            <th scope="col">Student</th>
            <th scope="col">College Roll Number</th>
            <th scope="col">Semester</th>
            <th scope="col">Section</th>
            <th scope="col">Courses / Credits</th>
            <th scope="col">Registration</th>
            <th scope="col" class="text-end">Actions</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($students as $row)
            @php($semester = $row->semester)
            @php($currentId = $semester?->status === 'current' ? $semester->id : 0)
            <tr>
                <td>@if ($row->registration->status === 'active' && $semester?->status !== 'completed')<input type="checkbox" class="form-check-input" form="semester-action" name="students[{{ $row->registration->id }}]" value="{{ $currentId }}" data-student @checked(array_key_exists($row->registration->id, (array) old('students', []))) aria-label="Select {{ $row->student?->name }}">@endif</td>
                <td><span class="fw-bold">{{ $row->student?->name ?? '—' }}</span><span class="d-block small text-muted">{{ $row->student?->father_name }}</span></td>
                <td>{{ $row->registration->college_roll_number ?: '—' }}</td>
                <td>@if (! $semester)<x-status-badge :active="false" label="Not Started" />@elseif ($currentId){{ 'Semester '.$semester->semester_number }}@else<x-status-badge :active="true" :label="\Modules\Academics\Models\StudentSemester::STATUSES[$semester->status]" />@endif</td>
                <td>{{ $semester?->section?->name ?? '—' }}</td>
                <td>{{ $semester ? $semester->courses_count.' / '.(int) $semester->courses_sum_credit_hours : '—' }}</td>
                <td><x-status-badge :active="$row->registration->status === 'active' ? true : null" :label="Str::headline($row->registration->status)" />@if ($clearance[$row->registration->id]->arrears > 0)<span class="d-block small text-danger mt-1">{{ $clearance[$row->registration->id]->overridden ? 'Unpaid Fees (Override)' : 'Unpaid Fees' }}</span>@endif</td>
                <td class="text-end"><div class="action-group"><a href="{{ route('student-semesters.student', $row->registration->id) }}" class="action-btn" title="View Semesters" aria-label="View Semesters"><i class="ti ti-eye" aria-hidden="true"></i></a></div></td>
            </tr>
        @empty
            <x-directory-empty columns="8" title="No Students Found" icon="ti-users-off" />
        @endforelse
        </tbody>
    </x-directory-table>

    <x-directory-table title="Sections" :records="$sections" record-label="section" class="mt-4">
        <thead><tr><th scope="col">Section Name</th><th scope="col">Capacity</th><th scope="col">Students</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @foreach ($sections as $section)
            <tr>
                <td><input form="section-{{ $section->id }}" name="name" value="{{ $section->name }}" maxlength="50" class="form-control" required aria-label="Section Name"></td>
                <td><input form="section-{{ $section->id }}" type="number" name="capacity" value="{{ $section->capacity }}" min="1" max="1000" class="form-control" placeholder="No Limit" aria-label="Capacity"></td>
                <td>{{ $sectionCounts[$section->id] ?? 0 }}</td>
                <td class="text-end">
                    <div class="action-group">
                        <form method="POST" id="section-{{ $section->id }}" action="{{ route('student-semesters.sections.update', [$sessionProgram, $section->id]) }}">@csrf @method('PUT')<button type="submit" class="action-btn" title="Save Section" aria-label="Save Section"><i class="ti ti-device-floppy" aria-hidden="true"></i></button></form>
                        <form method="POST" action="{{ route('student-semesters.sections.destroy', [$sessionProgram, $section->id]) }}" data-confirm-delete="Delete section {{ $section->name }}?">@csrf @method('DELETE')<button type="submit" class="action-btn action-danger" title="Delete Section" aria-label="Delete Section"><i class="ti ti-trash" aria-hidden="true"></i></button></form>
                    </div>
                </td>
            </tr>
        @endforeach
            <tr>
                <td><input form="new-section" name="name" maxlength="50" class="form-control" placeholder="New Section, Such as A" required aria-label="New Section Name"></td>
                <td><input form="new-section" type="number" name="capacity" min="1" max="1000" class="form-control" placeholder="No Limit" aria-label="New Section Capacity"></td>
                <td></td>
                <td class="text-end"><form method="POST" id="new-section" action="{{ route('student-semesters.sections.store', $sessionProgram) }}">@csrf<button type="submit" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Add Section</button></form></td>
            </tr>
        </tbody>
    </x-directory-table>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const action = document.getElementById('action');
    const all = document.getElementById('select-all');
    const boxes = [...document.querySelectorAll('[data-student]')];
    const refresh = () => {
        const selected = boxes.filter(box => box.checked).length;
        document.getElementById('selected-count').textContent = `${selected} Selected`;
        document.getElementById('apply-action').disabled = selected === 0;
        all.checked = selected > 0 && selected === boxes.length;
        all.indeterminate = selected > 0 && selected < boxes.length;
    };
    const showFields = () => document.querySelectorAll('[data-actions]').forEach(field => {
        field.hidden = !field.dataset.actions.split(' ').includes(action.value);
        field.querySelectorAll('input, select').forEach(input => { input.disabled = field.hidden; });
    });
    all.addEventListener('change', () => { boxes.forEach(box => { box.checked = all.checked; }); refresh(); });
    boxes.forEach(box => box.addEventListener('change', refresh));
    action.addEventListener('change', showFields);
    showFields();
    refresh();
})();
</script>
@endpush
