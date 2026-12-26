@extends('layouts.app')
@section('title', $lecture ? 'Edit Attendance' : 'Take Attendance')
@section('page-title', 'My Classes')

@section('content')
@php($open = $class->closed_at === null)
<div class="content">
    <x-page-header :title="$lecture ? 'Lecture Attendance' : 'Take Attendance'" :subtitle="$detail->code.' — '.$detail->title.' · '.$detail->group">
        <x-slot:actions><a href="{{ route('teaching.my.show', $class) }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Class</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <form method="POST" action="{{ $lecture ? route('teaching.my.lectures.update', [$class, $lecture]) : route('teaching.my.lectures.store', $class) }}" class="card">
        @csrf @if ($lecture) @method('PUT') @endif
        <div class="card-header"><h2 class="fs-17 mb-0">Lecture</h2></div>
        <div class="card-body"><fieldset class="row g-3" @disabled(! $open)>
            <div class="col-md-3"><label class="form-label" for="held_on">Date <span class="text-danger">*</span></label><input type="date" id="held_on" name="held_on" min="{{ $class->starts_on->toDateString() }}" max="{{ min($class->ends_on->toDateString(), today()->toDateString()) }}" value="{{ old('held_on', $lecture?->held_on->toDateString() ?? min($class->ends_on->toDateString(), today()->toDateString())) }}" class="form-control @error('held_on') is-invalid @enderror" required></div>
            <div class="col-md-3"><label class="form-label" for="starts_at">Start Time <span class="text-danger">*</span></label><input type="time" id="starts_at" name="starts_at" value="{{ old('starts_at', $lecture?->starts_at ?? $defaultTime) }}" class="form-control @error('starts_at') is-invalid @enderror" required></div>
            <div class="col-md-6"><label class="form-label" for="topic">Topic</label><input id="topic" name="topic" maxlength="255" value="{{ old('topic', $lecture?->topic) }}" class="form-control"></div>
        </fieldset></div>
        <div class="card-body p-0"><fieldset class="table-responsive" @disabled(! $open)>
            <table class="table erp-directory-table mb-0 align-middle" aria-label="Attendance">
                <thead><tr><th scope="col">Student</th><th scope="col">Attendance</th></tr></thead>
                <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td><span class="fw-bold">{{ $student->name }}</span><span class="d-block small text-muted">{{ $student->roll ?? '—' }}</span></td>
                        <td><div class="d-flex flex-wrap gap-3" role="radiogroup" aria-label="Attendance of {{ $student->name }}">
                            @foreach (\Modules\Teaching\Models\ClassAttendance::STATUSES as $value => $label)
                                <div class="form-check"><input type="radio" class="form-check-input" id="a-{{ $student->id }}-{{ $value }}" name="attendance[{{ $student->id }}]" value="{{ $value }}" @checked(old("attendance.{$student->id}", $statuses[$student->id] ?? ($lecture ? null : 'present')) === $value) required><label class="form-check-label" for="a-{{ $student->id }}-{{ $value }}">{{ $label }}</label></div>
                            @endforeach
                        </div></td>
                    </tr>
                @empty
                    <x-directory-empty columns="2" title="No Students in This Class" icon="ti-users-off" />
                @endforelse
                </tbody>
            </table>
        </fieldset></div>
        @if ($open)<div class="card-footer text-end"><button type="submit" class="btn btn-primary" @disabled($students->isEmpty() && ! $lecture)><i class="ti ti-device-floppy me-2" aria-hidden="true"></i>Save Attendance</button></div>@endif
    </form>
</div>
@endsection
