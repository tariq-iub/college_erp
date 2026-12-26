@extends('layouts.app')
@section('title', $assessment ? 'Edit Assessment' : 'Add Assessment')
@section('page-title', 'My Classes')

@section('content')
<div class="content">
    <x-page-header :title="$assessment ? 'Edit Assessment' : 'Add Assessment'" :subtitle="$detail->code.' — '.$detail->title.' · '.$detail->group">
        <x-slot:actions><a href="{{ $assessment ? route('teaching.my.assessments.show', [$class, $assessment]) : route('teaching.my.show', $class) }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <form method="POST" id="assessment" action="{{ $assessment ? route('teaching.my.assessments.update', [$class, $assessment]) : route('teaching.my.assessments.store', $class) }}" enctype="multipart/form-data" class="card">
        @csrf @if ($assessment) @method('PUT') @endif
        <div class="card-header"><h2 class="fs-17 mb-1">Assessment Details</h2><p class="small text-muted mb-0">Students see an assessment only after you publish it.</p></div>
        <div class="card-body"><div class="row g-3">
            <div class="col-md-6"><label class="form-label" for="title">Title <span class="text-danger">*</span></label><input id="title" name="title" maxlength="255" value="{{ old('title', $assessment?->title) }}" class="form-control @error('title') is-invalid @enderror" required></div>
            <div class="col-md-3"><label class="form-label" for="type">Type <span class="text-danger">*</span></label><select id="type" name="type" class="form-select">@foreach (\Modules\Teaching\Models\ClassAssessment::TYPES as $value => $label)<option value="{{ $value }}" @selected(old('type', $assessment?->type) === $value)>{{ $label }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label" for="mode">Method <span class="text-danger">*</span></label><select id="mode" name="mode" class="form-select @error('mode') is-invalid @enderror">@foreach (\Modules\Teaching\Models\ClassAssessment::MODES as $value => $label)<option value="{{ $value }}" @selected(old('mode', $assessment?->mode) === $value)>{{ $label }}</option>@endforeach</select></div>
            <div class="col-md-3" data-modes="marks upload"><label class="form-label" for="total_marks">Total Marks <span class="text-danger">*</span></label><input type="number" id="total_marks" name="total_marks" min="0.01" max="1000" step="0.01" value="{{ old('total_marks', $assessment?->total_marks) }}" class="form-control @error('total_marks') is-invalid @enderror" required></div>
            <div class="col-md-3" data-modes="online"><label class="form-label" for="duration_minutes">Duration in Minutes <span class="text-danger">*</span></label><input type="number" id="duration_minutes" name="duration_minutes" min="1" max="600" value="{{ old('duration_minutes', $assessment?->duration_minutes) }}" class="form-control @error('duration_minutes') is-invalid @enderror" required></div>
            <div class="col-md-3" data-modes="upload online"><label class="form-label" for="opens_at">Opens At</label><input type="datetime-local" id="opens_at" name="opens_at" value="{{ old('opens_at', $assessment?->opens_at?->format('Y-m-d\TH:i')) }}" class="form-control @error('opens_at') is-invalid @enderror"></div>
            <div class="col-md-3"><label class="form-label" for="due_at"><span class="text-body" id="due-label"></span></label><input type="datetime-local" id="due_at" name="due_at" value="{{ old('due_at', $assessment?->due_at?->format('Y-m-d\TH:i')) }}" class="form-control @error('due_at') is-invalid @enderror"></div>
            <div class="col-md-3" data-modes="upload"><div class="form-check mt-md-4 pt-md-2"><input type="hidden" name="allow_late" value="0"><input type="checkbox" class="form-check-input" id="allow_late" name="allow_late" value="1" @checked(old('allow_late', $assessment?->allow_late))><label class="form-check-label" for="allow_late">Accept Late Work</label></div></div>
            <div class="col-12"><label class="form-label" for="instructions">Instructions</label><textarea id="instructions" name="instructions" rows="4" maxlength="5000" class="form-control">{{ old('instructions', $assessment?->instructions) }}</textarea></div>
            <div class="col-12"><label class="form-label" for="file">Attachment</label><input type="file" id="file" name="file" class="form-control @error('file') is-invalid @enderror"><div class="form-text">@if ($assessment?->file_name)Current file: {{ $assessment->file_name }}. A new file replaces it. @endif{{ \Modules\Teaching\Services\ClassFiles::hint() }}</div></div>
        </div></div>
        <div class="card-footer text-end"><button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-2" aria-hidden="true"></i>Save Assessment</button></div>
    </form>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const mode = document.getElementById('mode');
    const refresh = () => {
        document.querySelectorAll('[data-modes]').forEach(field => {
            field.hidden = !field.dataset.modes.split(' ').includes(mode.value);
            field.querySelectorAll('input').forEach(input => { input.disabled = field.hidden; });
        });
        document.getElementById('due_at').required = mode.value !== 'marks';
        document.getElementById('due-label').textContent = { marks: 'Held On', upload: 'Deadline', online: 'Closes At' }[mode.value];
    };
    mode.addEventListener('change', refresh);
    refresh();
})();
</script>
@endpush
