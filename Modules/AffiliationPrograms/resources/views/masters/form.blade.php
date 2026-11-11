@extends('layouts.app')
@section('title', $title)
@section('page-title', $title)
@section('content')
<div class="content"><x-page-header :title="$item->exists ? 'Edit '.$title : 'Add '.$title" />@include('partials.alerts')
<form class="card" style="max-width:800px" method="POST" action="{{ $item->exists ? route('academics.'.$kind.'.update', $item->id) : route('academics.'.$kind.'.store') }}">@csrf @if($item->exists) @method('PUT') @endif<div class="card-body">
@if(in_array($kind,['levels','faculties']))<label for="name" class="form-label">Name</label><input class="form-control mb-3" id="name" name="name" value="{{ old('name',$item->name) }}" required maxlength="255">@else<label for="title" class="form-label">Title</label><input class="form-control mb-3" id="title" name="title" value="{{ old('title',$item->title) }}" required maxlength="255">@endif
@if($kind === 'levels')<label for="bootstrap_class" class="form-label">Badge CSS classes</label><input class="form-control mb-3" id="bootstrap_class" name="bootstrap_class" value="{{ old('bootstrap_class',$item->bootstrap_class) }}" maxlength="255">@endif
@if($kind === 'programs')
<label for="code" class="form-label">Code</label><input class="form-control mb-3" id="code" name="code" value="{{ old('code',$item->code) }}" maxlength="255">
<label for="program_level_id" class="form-label">Program level</label><select class="form-select mb-3" id="program_level_id" name="program_level_id" required><option value="">Select level</option>@foreach($levels as $level)<option value="{{ $level->id }}" @selected(old('program_level_id',$item->program_level_id)==$level->id)>{{ $level->name }}</option>@endforeach</select>
<label for="faculty_id" class="form-label">Faculty</label><select class="form-select mb-3" id="faculty_id" name="faculty_id"><option value="">None</option>@foreach($faculties as $faculty)<option value="{{ $faculty->id }}" @selected(old('faculty_id',$item->faculty_id)==$faculty->id)>{{ $faculty->name }}</option>@endforeach</select>
<label for="fee_template_id" class="form-label">Fee Template</label><select class="form-select mb-3" id="fee_template_id" name="fee_template_id"><option value="">None</option>@foreach($templates as $template)<option value="{{ $template->id }}" @selected(old('fee_template_id',$item->fee_template_id)==$template->id)>{{ $template->title }}</option>@endforeach</select>
<label for="duration" class="form-label">Duration</label><input type="number" min="1" class="form-control mb-3" id="duration" name="duration" value="{{ old('duration',$item->duration) }}">
<label for="duration_unit" class="form-label">Duration unit</label><select class="form-select mb-3" id="duration_unit" name="duration_unit"><option value="">Select unit</option>@foreach(['semester'=>'Semester','year'=>'Year'] as $value=>$label)<option value="{{ $value }}" @selected(old('duration_unit',$item->duration_unit)===$value)>{{ $label }}</option>@endforeach</select>
<label for="remarks" class="form-label">Remarks</label><textarea class="form-control mb-3" id="remarks" name="remarks">{{ old('remarks',$item->remarks) }}</textarea>
@endif
@if(in_array($kind,['programs','fee-heads']))<label for="is_active" class="form-label">Status</label><select class="form-select mb-3" id="is_active" name="is_active"><option value="1" @selected((string)old('is_active',$item->exists ? (int)$item->is_active : 1)==='1')>Active</option><option value="0" @selected((string)old('is_active',$item->exists ? (int)$item->is_active : 1)==='0')>Inactive</option></select>@endif
</div>
<div class="card-footer d-flex flex-wrap gap-2">
    <button class="btn btn-primary">Save</button>
    <a href="{{ route('academics.'.$kind.'.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
</form>
</div>
@endsection
