@extends('layouts.app')
@section('title', 'Affiliation Programs')
@section('page-title', 'Affiliation Programs')
@section('content')
<div class="content">
 <x-page-header title="Affiliation Programs" subtitle="Manage university affiliations and versioned program templates." />
 @include('partials.alerts')
 @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
 <div class="row g-3 mb-4">
  <div class="col-lg-4"><form class="card h-100" method="POST" action="{{ route('affiliation-programs.affiliations.store') }}">@csrf<h2 class="card-header">Add Affiliation</h2><div class="card-body">
   <label for="institution_id" class="form-label">Institution</label><select required id="institution_id" name="institution_id" class="form-select mb-2"><option value="">Select institution</option>@foreach($institutions as $i)<option value="{{ $i->id }}" @selected(old('institution_id') == $i->id)>{{ $i->name }}</option>@endforeach</select>
   <label for="university_name" class="form-label">University name</label><input required id="university_name" name="university_name" value="{{ old('university_name') }}" class="form-control mb-2">
   <label for="affiliation_code" class="form-label">Affiliation code</label><input required id="affiliation_code" name="code" class="form-control mb-3"></div>
  <div class="card-footer"><button class="btn btn-primary">Add Affiliation</button></div></form></div>
  <div class="col-lg-4"><form class="card h-100" method="POST" action="{{ route('affiliation-programs.programs.store') }}">@csrf<h2 class="card-header">Add Program</h2><div class="card-body">
   <label for="affiliation_id" class="form-label">Affiliation</label><select required id="affiliation_id" name="affiliation_id" class="form-select mb-2"><option value="">Select affiliation</option>@foreach($affiliations as $a)<option value="{{ $a->id }}">{{ $a->institution->name }} — {{ $a->university_name }} ({{ $a->code }})</option>@endforeach</select>
   <label for="program_name" class="form-label">Program name</label><input required id="program_name" name="name" class="form-control mb-2"><label for="program_code" class="form-label">Program code</label><input required id="program_code" name="code" class="form-control mb-3"></div>
  <div class="card-footer"><button class="btn btn-primary">Add Program</button></div></form></div>
  <div class="col-lg-4"><form class="card h-100" method="POST" action="{{ route('affiliation-programs.versions.store') }}">@csrf<h2 class="card-header">Create Template Draft</h2><div class="card-body">
   <label for="program_id" class="form-label">Program</label><select required id="program_id" name="program_id" class="form-select mb-2"><option value="">Select program</option>@foreach($programs as $p)<option value="{{ $p->id }}">{{ $p->affiliation->institution->name }} — {{ $p->affiliation->university_name }} — {{ $p->name }} ({{ $p->code }})</option>@endforeach</select>
   @include('affiliation-programs::fields', ['version' => null])</div>
  <div class="card-footer"><button class="btn btn-primary">Create Draft</button></div></form></div>
 </div>
 <div class="card"><h2 class="card-header">Programs and Templates</h2><div class="card-body">
 @forelse($programs as $p)
  <section class="border-top py-3"><h3 class="fs-6">{{ $p->name }} ({{ $p->code }})</h3><p class="text-secondary">{{ $p->affiliation->institution->name }} — {{ $p->affiliation->university_name }}</p>
   @forelse($p->versions as $v)
    <div class="d-flex flex-wrap align-items-center gap-2 mb-2"><span>Version {{ $v->version }}: {{ $v->title }} — {{ $v->duration_months }} months, {{ $v->term_count }} terms, {{ $v->credit_hours }} credits</span><x-status-badge :active="$v->published_at ? true : null" :label="$v->published_at ? 'Published' : 'Draft'" />
    <a href="{{ route('affiliation-programs.curriculum.show', $v) }}" class="action-btn" title="View Curriculum" aria-label="View Curriculum for {{ $v->title }}"><i class="ti ti-eye" aria-hidden="true"></i></a> @if(!$v->published_at)<a href="{{ route('affiliation-programs.versions.edit', $v) }}" class="action-btn" title="Edit Template" aria-label="Edit {{ $v->title }}"><i class="ti ti-edit" aria-hidden="true"></i></a><form method="POST" action="{{ route('affiliation-programs.versions.publish',$v) }}" onsubmit="return confirm('Publish this version? It cannot be edited afterward.');">@csrf<button class="btn btn-sm btn-outline-primary">Publish</button></form>@endif</div>
    @if($v->requirements)<p class="small text-secondary" style="white-space: pre-wrap">{{ $v->requirements }}</p>@endif
   @empty <p>No template versions yet.</p> @endforelse
  </section>
 @empty <p>No programs yet.</p> @endforelse
 </div></div>
</div>
@endsection

