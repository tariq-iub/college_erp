@extends('layouts.app')
@section('title', 'Award Scholarship')
@section('page-title', 'Scholarships')

@section('content')
<div class="content">
    <x-page-header title="Award Scholarship" subtitle="Choose the program first, then the student.">
        <x-slot:actions><a href="{{ route('scholarships.awards.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Scholarships</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <form method="GET" class="card filter-card mb-4"><div class="card-body"><div class="row g-3 align-items-end">
        <div class="col-md-8"><label class="form-label" for="program_id">Program</label><select id="program_id" name="program_id" class="form-select" required><option value="">Select Program</option>@foreach ($programs as $offering)<option value="{{ $offering->id }}" @selected($program === $offering->id)>{{ $offering->program }} — {{ $offering->session }}</option>@endforeach</select></div>
        <div class="col-md-4 filter-actions"><button type="submit" class="btn btn-outline-primary">Show Students</button></div>
    </div></div></form>
    @if ($program && $people->isEmpty())
        <div class="alert alert-info">This program has no active students.</div>
    @elseif ($types->isEmpty())
        <div class="alert alert-info">Add a scholarship type on the Scholarships page first.</div>
    @elseif ($program)
        <form method="POST" action="{{ route('scholarships.awards.store') }}" class="card">
            @csrf
            <div class="card-header"><h2 class="fs-17 mb-0">Scholarship</h2></div>
            <div class="card-body"><div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="registration_id">Student <span class="text-danger">*</span></label><select id="registration_id" name="registration_id" class="form-select erp-select2" required><option value="">Select Student</option>@foreach ($people as $registration)<option value="{{ $registration->id }}" @selected((int) old('registration_id') === $registration->id)>{{ $registration->college_roll_number ?? '—' }} — {{ $names[$registration->student_id]->name ?? '' }}</option>@endforeach</select></div>
                <div class="col-md-6"><label class="form-label" for="type_id">Scholarship <span class="text-danger">*</span></label><select id="type_id" name="type_id" class="form-select" required><option value="">Select Scholarship</option>@foreach ($types as $type)<option value="{{ $type->id }}" @selected((int) old('type_id') === $type->id)>{{ $type->name }} ({{ $type::label($type->kind, $type->value) }})</option>@endforeach</select></div>
                <div class="col-md-3"><label class="form-label" for="from_semester">From Semester <span class="text-danger">*</span></label><input type="number" id="from_semester" name="from_semester" min="1" max="20" value="{{ old('from_semester', 1) }}" class="form-control" required></div>
                <div class="col-md-3"><label class="form-label" for="to_semester">To Semester</label><input type="number" id="to_semester" name="to_semester" min="1" max="20" value="{{ old('to_semester') }}" class="form-control"><div class="form-text">Leave empty for every later semester.</div></div>
                <div class="col-md-6"><label class="form-label" for="note">Note</label><input id="note" name="note" maxlength="255" value="{{ old('note') }}" class="form-control" placeholder="For example, approval letter number"></div>
            </div></div>
            <div class="card-footer text-end"><button type="submit" class="btn btn-primary">Award Scholarship</button></div>
        </form>
    @endif
</div>
@endsection
@push('css')<link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">@endpush
@push('scripts')
<script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}"></script>
<script>$(() => $('select.erp-select2').select2({width: '100%', selectionCssClass: 'form-select erp-select2-selection', dropdownCssClass: 'erp-select2-dropdown'}));</script>
@endpush
