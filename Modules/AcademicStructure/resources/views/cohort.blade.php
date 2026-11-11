@extends('layouts.app')
@section('title', 'Cohort Semesters')
@section('page-title', 'Cohort Semesters')
@section('content')
<div class="content">
 <x-page-header :title="$cohort->name" :subtitle="$cohort->templateVersion->program->name . ' — ' . $cohort->templateVersion->title . ' v' . $cohort->templateVersion->version">
  <x-slot:actions><a href="{{ route('academic-structure.index') }}" class="btn btn-outline-secondary">Back</a></x-slot:actions>
 </x-page-header>
 @include('partials.alerts')
 @if($errors->any())<div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
 <p>{{ $cohort->academicYear->institution->name }} — starting year {{ $cohort->academicYear->name }}. Semester dates must lie within the selected academic year.</p>
 <div class="row g-3"><div class="col-lg-5"><form method="POST" action="{{ route('academic-structure.semesters.store',$cohort) }}" class="card">@csrf<h2 class="card-header">Schedule a Semester</h2><div class="card-body">
 <label for="curriculum_semester_id" class="form-label">Curriculum semester</label><select required id="curriculum_semester_id" name="curriculum_semester_id" class="form-select mb-2"><option value="">Select semester</option>@foreach($cohort->templateVersion->semesters as $s)<option value="{{ $s->id }}" @selected(old('curriculum_semester_id') == $s->id)>{{ $s->number }} — {{ $s->name }}</option>@endforeach</select>
 <label for="academic_year_id" class="form-label">Academic year</label><select required id="academic_year_id" name="academic_year_id" class="form-select mb-2"><option value="">Select year</option>@foreach($years as $y)<option value="{{ $y->id }}" @selected(old('academic_year_id') == $y->id)>{{ $y->name }} ({{ $y->starts_on->format('Y-m-d') }} to {{ $y->ends_on->format('Y-m-d') }})</option>@endforeach</select>
 <label for="starts_on" class="form-label">Start date</label><input required type="date" id="starts_on" name="starts_on" value="{{ old('starts_on') }}" class="form-control mb-2">
 <label for="ends_on" class="form-label">End date</label><input required type="date" id="ends_on" name="ends_on" value="{{ old('ends_on') }}" class="form-control mb-3"></div>
 <div class="card-footer"><button class="btn btn-primary">Schedule Semester</button></div></form></div><div class="col-lg-7"><section class="card"><h2 class="card-header">Scheduled Semesters</h2><div class="card-body">
 @forelse($cohort->schedules->sortBy(fn($s)=>$s->curriculumSemester->number) as $schedule)<div class="border-top py-3"><h3 class="fs-6">{{ $schedule->curriculumSemester->number }} — {{ $schedule->curriculumSemester->name }}</h3><p>{{ $schedule->academicYear->name }}: {{ $schedule->starts_on->format('Y-m-d') }} to {{ $schedule->ends_on->format('Y-m-d') }}</p><ul>@foreach($schedule->curriculumSemester->courses as $course)<li>{{ $course->code }} — {{ $course->title }} ({{ $course->credit_hours }} credits)</li>@endforeach</ul><details><summary class="action-btn" title="Edit Schedule Dates" aria-label="Edit Schedule Dates"><i class="ti ti-edit" aria-hidden="true"></i></summary><form class="mt-2" method="POST" action="{{ route('academic-structure.semesters.update',[$cohort,$schedule]) }}">@csrf @method('PUT')
 <label for="year_{{ $schedule->id }}" class="form-label">Academic year</label><select id="year_{{ $schedule->id }}" name="academic_year_id" class="form-select mb-2" required>@foreach($years as $y)<option value="{{ $y->id }}" @selected($schedule->academic_year_id === $y->id)>{{ $y->name }}</option>@endforeach</select>
 <label for="start_{{ $schedule->id }}" class="form-label">Start date</label><input id="start_{{ $schedule->id }}" name="starts_on" type="date" value="{{ $schedule->starts_on->format('Y-m-d') }}" class="form-control mb-2" required>
 <label for="end_{{ $schedule->id }}" class="form-label">End date</label><input id="end_{{ $schedule->id }}" name="ends_on" type="date" value="{{ $schedule->ends_on->format('Y-m-d') }}" class="form-control mb-2" required><button class="btn btn-outline-primary btn-sm">Save Schedule</button></form></details></div>@empty<p>No semesters scheduled.</p>@endforelse
 </div></section></div></div>
</div>
@endsection
