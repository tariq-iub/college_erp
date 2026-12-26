@extends('layouts.app')
@section('title', $scheme->exists ? 'Edit Grade Scheme' : 'Add Grade Scheme')
@section('page-title', 'Grade Schemes')

@section('content')
@php($rows = array_values(old('bands', $bands)))
<div class="content">
    <x-page-header :title="$scheme->exists ? 'Edit Grade Scheme' : 'Add Grade Scheme'" subtitle="Check every value against your university's rules.">
        <x-slot:actions><a href="{{ route('examinations.schemes.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Grade Schemes</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    @if ($locked)<div class="alert alert-info">Results are published with this scheme, so it cannot change. <a href="{{ route('examinations.schemes.create', ['copy' => $scheme->id]) }}">Copy it</a> to use different rules in future exams.</div>@endif
    <form method="POST" action="{{ $scheme->exists ? route('examinations.schemes.update', $scheme) : route('examinations.schemes.store') }}">
        @csrf @if ($scheme->exists) @method('PUT') @endif
        <fieldset @disabled($locked)>
        <section class="card mb-4">
            <div class="card-header"><h2 class="fs-17 mb-0">Rules</h2></div>
            <div class="card-body"><div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="name">Name <span class="text-danger">*</span></label><input id="name" name="name" maxlength="100" value="{{ old('name', $scheme->name) }}" class="form-control @error('name') is-invalid @enderror" required></div>
                <div class="col-md-6"><label class="form-label" for="repeat_rule">Repeated Courses <span class="text-danger">*</span></label><select id="repeat_rule" name="repeat_rule" class="form-select">@foreach ($scheme::REPEAT_RULES as $value => $label)<option value="{{ $value }}" @selected(old('repeat_rule', $scheme->repeat_rule) === $value)>{{ $label }}</option>@endforeach</select><div class="form-text">Which attempt counts in the CGPA when a course is taken again in a later semester.</div></div>
                <div class="col-md-6"><label class="form-label" for="final_pass_percentage">Minimum Percentage in the Final Exam</label><input type="number" id="final_pass_percentage" name="final_pass_percentage" min="0" max="100" step="0.01" value="{{ old('final_pass_percentage', $scheme->final_pass_percentage) }}" class="form-control @error('final_pass_percentage') is-invalid @enderror"><div class="form-text">Below this, a student fails the course whatever the total is. Leave blank for no separate minimum.</div></div>
                <div class="col-md-6"><label class="form-label" for="max_supply_courses">Failed Courses Allowed for Supply</label><input type="number" id="max_supply_courses" name="max_supply_courses" min="0" max="50" value="{{ old('max_supply_courses', $scheme->max_supply_courses) }}" class="form-control @error('max_supply_courses') is-invalid @enderror"><div class="form-text">A semester with more failed courses than this is shown as Fail instead of Supply. Leave blank for no limit.</div></div>
            </div></div>
        </section>
        <section class="card">
            <div class="card-header d-flex justify-content-between align-items-center gap-2"><div><h2 class="fs-17 mb-1">Grades</h2><p class="small text-muted mb-0">The lowest grade must start at 0% and be a failing grade. Clear a row to remove it.</p></div><button type="button" id="add-grade" class="btn btn-outline-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Add Grade</button></div>
            <div class="card-body p-0"><div class="table-responsive"><table class="table erp-directory-table mb-0 align-middle" aria-label="Grades">
                <thead><tr><th scope="col">Grade</th><th scope="col">From Percentage</th><th scope="col">Grade Points</th><th scope="col">Passing</th></tr></thead>
                <tbody id="grades">
                @foreach ([...$rows, []] as $index => $band)
                    @if ($loop->last)</tbody><template id="grade-row">@php($index = '__')@endif
                    <tr>
                        <td><input name="bands[{{ $index }}][grade]" maxlength="10" value="{{ $band['grade'] ?? '' }}" class="form-control" aria-label="Grade"></td>
                        <td><input type="number" name="bands[{{ $index }}][min_percentage]" min="0" max="100" step="0.01" value="{{ $band['min_percentage'] ?? '' }}" class="form-control" aria-label="From Percentage"></td>
                        <td><input type="number" name="bands[{{ $index }}][grade_points]" min="0" max="10" step="0.01" value="{{ $band['grade_points'] ?? '' }}" class="form-control" aria-label="Grade Points"></td>
                        <td><input type="checkbox" name="bands[{{ $index }}][is_passing]" value="1" class="form-check-input" @checked($band['is_passing'] ?? false) aria-label="Passing"></td>
                    </tr>
                    @if ($loop->last)</template>@endif
                @endforeach
            </table></div></div>
            <div class="card-footer text-end"><button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-2" aria-hidden="true"></i>Save Grade Scheme</button></div>
        </section>
        </fieldset>
    </form>
</div>
@endsection

@push('scripts')
<script>
(() => {
    let next = {{ count($rows) }};
    document.getElementById('add-grade').addEventListener('click', () => {
        const row = document.getElementById('grade-row').content.cloneNode(true);
        row.querySelectorAll('input').forEach(input => { input.name = input.name.replace('__', next); });
        next++;
        document.getElementById('grades').append(row);
    });
})();
</script>
@endpush
