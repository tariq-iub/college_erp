@extends('layouts.app')
@section('title', $report->title)
@section('page-title', 'Reports')

@section('content')
<div class="content">
    <x-page-header :title="$report->title" :subtitle="$report->note">
        <x-slot:actions>
            @if ($report->rows)<a href="{{ request()->fullUrlWithQuery(['format' => 'csv', 'page' => null]) }}" class="btn btn-primary"><i class="ti ti-download me-2" aria-hidden="true"></i>Download CSV</a>@endif
            <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Reports</a>
        </x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <form method="GET" action="{{ url()->current() }}" class="card filter-card mb-4">
        <div class="card-body"><div class="row g-3 align-items-end">
            @foreach (['from' => 'From', 'to' => in_array('from', $fields, true) ? 'To' : 'As Of'] as $field => $label)@if (in_array($field, $fields, true))<div class="col-md-3"><label class="form-label" for="{{ $field }}">{{ $label }}</label><input type="date" id="{{ $field }}" name="{{ $field }}" value="{{ $values[$field] }}" class="form-control"></div>@endif @endforeach
            @if (in_array('program', $fields, true))<div class="col-md-4"><label class="form-label" for="program_id">Program</label><select id="program_id" name="program_id" class="form-select" @required($programRequired)><option value="">{{ $programRequired ? 'Select Program' : 'All Programs' }}</option>@foreach ($programs as $program)<option value="{{ $program->id }}" @selected($values['program_id'] === $program->id)>{{ $program->program }} — {{ $program->session }}</option>@endforeach</select></div>@endif
            @if (in_array('below', $fields, true))<div class="col-md-3"><label class="form-label" for="below">Attendance Below (%)</label><input type="number" id="below" name="below" min="1" max="100" value="{{ $values['below'] }}" class="form-control"></div>@endif
            <div class="col-auto filter-actions"><button type="submit" class="btn btn-primary"><i class="ti ti-filter me-2" aria-hidden="true"></i>Show Report</button></div>
        </div></div>
    </form>
    <x-directory-table :title="$report->title" :records="$rows" record-label="row">
        <thead><tr>@foreach ($report->columns as $index => $column)<th scope="col" @class(['text-end' => $report->isNumeric($index)])>{{ $column }}</th>@endforeach</tr></thead>
        <tbody>
        @forelse ($rows as $row)
            <tr>@foreach ($row as $index => $value)<td @class(['text-end' => $report->isNumeric($index)])>{{ $value === null || $value === '' ? '—' : (is_int($value) ? number_format($value) : (is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) ? format_date($value) : $value)) }}</td>@endforeach</tr>
        @empty
            <x-directory-empty :columns="count($report->columns)" title="Nothing to Show" icon="ti-report-off" />
        @endforelse
        @if ($report->totals && ! $rows->hasMorePages())<tr>@foreach ($report->totals as $index => $value)<td @class(['fw-bold', 'text-end' => $report->isNumeric($index)])>{{ is_int($value) || is_float($value) ? number_format($value) : $value }}</td>@endforeach</tr>@endif
        </tbody>
    </x-directory-table>
</div>
@endsection
