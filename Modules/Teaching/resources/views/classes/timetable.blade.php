@extends('layouts.app')
@section('title', 'Timetable')
@section('page-title', 'Timetable')

@section('content')
<div class="content">
    <x-page-header title="Timetable" subtitle="Weekly periods of the classes that run on a date." />
    @include('partials.alerts')
    <div class="card filter-card mb-4">
        <div class="card-header"><h2 class="fs-17 mb-0">Filter Timetable</h2></div>
        <div class="card-body">
            <form method="GET" action="{{ route('teaching.timetable.index') }}" class="row g-3 align-items-end">
                <div class="col-md-4"><label for="program_id" class="form-label">Program</label><select id="program_id" name="program_id" class="form-select"><option value="">All Programs</option>@foreach ($programs as $program)<option value="{{ $program->id }}" @selected((int) ($filters['program_id'] ?? 0) === $program->id)>{{ $program->program }} — {{ $program->session }}</option>@endforeach</select></div>
                <div class="col-md-2"><label for="semester" class="form-label">Semester</label><input type="number" id="semester" name="semester" min="1" max="255" value="{{ $filters['semester'] ?? '' }}" class="form-control"></div>
                <div class="col-md-3"><label for="teacher_id" class="form-label">Teacher</label><select id="teacher_id" name="teacher_id" class="form-select"><option value="">All Teachers</option>@foreach ($teachers as $id => $name)<option value="{{ $id }}" @selected((int) ($filters['teacher_id'] ?? 0) === $id)>{{ $name }}</option>@endforeach</select></div>
                <div class="col-md-3"><label for="room" class="form-label">Room</label><select id="room" name="room" class="form-select"><option value="">All Rooms</option>@foreach ($rooms as $room)<option value="{{ $room }}" @selected(($filters['room'] ?? '') === $room)>{{ $room }}</option>@endforeach</select></div>
                <div class="col-md-4"><label for="date" class="form-label">Date</label><input type="date" id="date" name="date" value="{{ $date }}" class="form-control"></div>
                <div class="col-md-8 d-flex justify-content-md-end gap-2 filter-actions"><button type="submit" class="btn btn-primary"><i class="ti ti-filter me-2" aria-hidden="true"></i>Apply Filter</button><a href="{{ route('teaching.timetable.index') }}" class="btn btn-outline-secondary">Reset</a></div>
            </form>
        </div>
    </div>
    <section class="card"><div class="card-header"><h2 class="fs-17 mb-0">Weekly Timetable</h2></div><div class="card-body p-0">@include('teaching::partials.week')</div></section>
</div>
@endsection
