@extends('layouts.app')
@section('title','Manage Study Plan')
@push('css')
<style>
@media (min-width: 992px) {
    .study-plan-course-panel { position: sticky; top: 80px; }
    #course-pool { max-height: max(100px, calc(100vh - 430px)); overflow-y: auto; }
}
@media (max-width: 991.98px) {
    #course-pool { max-height: 45vh; overflow-y: auto; }
}
</style>
@endpush
@section('content')
<div class="content"><x-page-header title="Manage Study Plan" :subtitle="($sessionProgram->program?->title ?: 'Program').' · '.($sessionProgram->academicSession?->name ?: 'Session')"><x-slot:actions><a class="btn btn-outline-secondary" href="{{ route('study-plans.index') }}">Back to Study Plans</a>
@if ($sessionProgram->isPlanLocked())
<form method="POST" class="d-inline" action="{{ route('study-plans.unlock', $sessionProgram) }}" data-confirm-delete="{{ $hasRegistrations ? 'Students are registered in this program. Changes to its courses will affect them.' : 'Courses in this study plan can be changed again.' }}" data-confirm-title="Unlock Study Plan?" data-confirm-button="Unlock">@csrf @method('DELETE')<button type="submit" class="btn btn-outline-danger"><i class="ti ti-lock-open me-2" aria-hidden="true"></i>Unlock Study Plan</button></form>
@else
<form method="POST" class="d-inline" action="{{ route('study-plans.lock', $sessionProgram) }}">@csrf<button type="submit" class="btn btn-primary"><i class="ti ti-lock me-2" aria-hidden="true"></i>Lock Study Plan</button></form>
@endif
</x-slot:actions></x-page-header>@include('partials.alerts')
@include('academics::study-plans.plan-controls')
<div class="card mb-4"><div class="card-header"><h2 class="fs-17 mb-0">Study Plan Summary</h2></div><div class="card-body"><div class="d-flex flex-wrap align-items-center gap-2"><span class="meta-chip">{{ $sessionProgram->academicSession?->name ?: '—' }}</span><span class="meta-chip">{{ $sessionProgram->program?->title ?: '—' }}</span><span class="meta-chip">{{ $sessionProgram->university?->name ?: '—' }}</span><span class="meta-chip" id="summary-semesters"></span><span class="meta-chip" id="summary-courses"></span><span class="meta-chip" id="summary-credits"></span></div><div class="d-flex flex-wrap gap-2 mt-3" id="summary-categories"></div></div></div>
<div class="row g-3"><div class="col-lg-4"><div class="card study-plan-course-panel"><div class="card-header"><div><h2 class="fs-17 mb-1">Available Courses</h2><p class="small text-secondary mb-0">Drag a course or choose a semester and select Add.</p></div></div><div class="card-body"><label class="form-label" for="pool-search">Search Courses</label><input id="pool-search" type="search" class="form-control mb-3" placeholder="Course Code or Title"><div class="d-flex flex-wrap gap-2 mb-3" role="group" aria-label="Credit Type"><button type="button" class="btn btn-sm btn-primary" data-pool-filter="all" aria-pressed="true">All</button><button type="button" class="btn btn-sm btn-outline-primary" data-pool-filter="lab" aria-pressed="false">With Lab</button><button type="button" class="btn btn-sm btn-outline-primary" data-pool-filter="theory" aria-pressed="false">Theory Only</button></div><div id="course-pool" tabindex="0" aria-label="Available Courses"></div><p id="pool-empty" class="text-secondary small mb-0" hidden>No available courses match the filter.</p></div></div></div>
<div class="col-lg-8"><div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"><div><h2 class="fs-17 mb-1">Semester Workspace</h2><p class="small text-secondary mb-0">Drag courses between semesters or use the semester selector.</p></div><div class="btn-group" role="group" aria-label="Workspace Layout"><button id="layout-grid" type="button" class="btn btn-outline-primary active" aria-pressed="true">Grid</button><button id="layout-stack" type="button" class="btn btn-outline-primary" aria-pressed="false">Stacked</button></div></div><div id="study-plan-status" role="status" aria-live="polite" class="visually-hidden"></div><div class="row g-3" id="semester-workspace"></div></div></div></div>
@endsection
@push('scripts')
<script src="{{ asset('assets/plugins/sortablejs/Sortable.min.js') }}"></script>
<script>
window.studyPlanConfig = {{ Illuminate\Support\Js::from(['state'=>$state,'semesters'=>$semesterCount,'routes'=>['state'=>route('study-plans.state',$sessionProgram),'add'=>route('study-plans.courses.store',$sessionProgram),'order'=>route('study-plans.order',$sessionProgram),'update'=>route('study-plans.courses.update',[$sessionProgram,'__ID__']),'remove'=>route('study-plans.courses.destroy',[$sessionProgram,'__ID__']),'upload'=>route('study-plans.outlines.upload',[$sessionProgram,'__ID__']),'removeOutline'=>route('study-plans.outlines.destroy',[$sessionProgram,'__ID__'])]]) }};
</script>
<script src="{{ asset('assets/js/study-plan-builder.js') }}?v=plan-lock-1"></script>
@endpush
