@extends('layouts.app')
@section('title', 'Academic structure')
@section('page-title', 'Academic structure')
@section('content')
<div class="content">
 <x-page-header title="Academic structure" subtitle="Create academic years and cohorts using published program curricula." />
 @include('partials.alerts')
 @if($errors->any())<div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
 <div class="row g-3 mb-4">
  <div class="col-lg-6"><form method="POST" action="{{ route('academic-structure.years.store') }}" class="card h-100">@csrf<div class="card-body"><h2 class="fs-5">Create academic year</h2>
   <label for="year_institution" class="form-label">Institution</label><select required id="year_institution" name="institution_id" class="form-select mb-2"><option value="">Select institution</option>@foreach($institutions as $i)<option value="{{ $i->id }}" @selected(old('institution_id') == $i->id)>{{ $i->name }}</option>@endforeach</select>
   <label for="year_name" class="form-label">Academic year name</label><input required maxlength="100" id="year_name" name="name" class="form-control mb-2">
   <label for="year_start" class="form-label">Start date</label><input required type="date" id="year_start" name="starts_on" class="form-control mb-2">
   <label for="year_end" class="form-label">End date</label><input required type="date" id="year_end" name="ends_on" class="form-control mb-3"><button class="btn btn-primary">Create year</button>
  </div></form></div>
  <div class="col-lg-6"><form method="POST" action="{{ route('academic-structure.cohorts.store') }}" class="card h-100">@csrf<div class="card-body"><h2 class="fs-5">Create cohort</h2>
   <label for="academic_year_id" class="form-label">Starting academic year</label><select required id="academic_year_id" name="academic_year_id" class="form-select mb-2"><option value="">Select academic year</option>@foreach($years as $y)<option value="{{ $y->id }}">{{ $y->institution->name }} — {{ $y->name }}</option>@endforeach</select>
   <label for="template_version_id" class="form-label">Published program template</label><select required id="template_version_id" name="template_version_id" class="form-select mb-2"><option value="">Select template</option>@foreach($versions as $v)<option value="{{ $v->id }}">{{ $v->program->affiliation->institution->name }} — {{ $v->program->affiliation->university_name }} — {{ $v->program->name }} — {{ $v->title }} (v{{ $v->version }})</option>@endforeach</select>
   <label for="cohort_code" class="form-label">Cohort code</label><input required maxlength="50" id="cohort_code" name="code" class="form-control mb-2"><label for="cohort_name" class="form-label">Cohort name</label><input required maxlength="200" id="cohort_name" name="name" class="form-control mb-3"><button class="btn btn-primary">Create cohort</button>
  </div></form></div>
 </div>
 <section class="card mb-3"><div class="card-body"><h2 class="fs-5">Academic years</h2><ul class="mb-0">@forelse($years as $y)<li>{{ $y->institution->name }} — {{ $y->name }} ({{ $y->starts_on->format('Y-m-d') }} to {{ $y->ends_on->format('Y-m-d') }})</li>@empty<li>No academic years yet.</li>@endforelse</ul></div></section>
 <section class="card"><div class="card-body"><h2 class="fs-5">Cohorts</h2><div class="table-responsive"><table class="table"><thead><tr><th scope="col">Cohort</th><th scope="col">Starting year</th><th scope="col">Program and template</th><th scope="col" class="text-end">Actions</th></tr></thead><tbody>
 @forelse($cohorts as $cohort)<tr><td>{{ $cohort->name }} ({{ $cohort->code }})</td><td>{{ $cohort->academicYear->institution->name }} — {{ $cohort->academicYear->name }}</td><td>{{ $cohort->templateVersion->program->affiliation->university_name }} — {{ $cohort->templateVersion->program->name }} / {{ $cohort->templateVersion->title }} v{{ $cohort->templateVersion->version }}</td><td><div class="action-group"><a href="{{ route('academic-structure.cohorts.show', $cohort) }}" class="action-btn" title="View semesters" aria-label="View semesters for {{ $cohort->name }}"><i class="ti ti-eye" aria-hidden="true"></i></a></div></td></tr>@empty<tr><td colspan="4">No cohorts yet.</td></tr>@endforelse
 </tbody></table></div>{{ $cohorts->links() }}</div></section>
</div>
@endsection
