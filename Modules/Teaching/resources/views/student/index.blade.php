@extends('layouts.app')
@section('title', 'My Classes')
@section('page-title', 'My Classes')

@section('content')
<div class="content">
    <x-page-header title="My Classes" subtitle="Your teachers, timetable, attendance, materials, and assessments." />
    @include('partials.alerts')
    <x-directory-table title="Classes" :records="$classes" record-label="class" class="mb-4">
        <thead><tr><th scope="col">Course</th><th scope="col">Teacher</th><th scope="col">Semester</th><th scope="col">Attendance</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($classes as $class)
            @php($detail = $details[$class->id])
            <tr>
                <td><span class="fw-bold">{{ $detail->code }}</span><span class="d-block small text-muted">{{ $detail->title }}</span></td><td>{{ $detail->teacher }}</td><td>{{ $detail->group }}</td>
                <td>{{ $attendance[$class->id]?->percent !== null ? $attendance[$class->id]->percent.'%' : '—' }}</td>
                <td class="text-end"><div class="action-group"><a href="{{ route('student.classes.show', $class) }}" class="action-btn" title="Open Class" aria-label="Open Class"><i class="ti ti-eye" aria-hidden="true"></i></a></div></td>
            </tr>
        @empty
            <x-directory-empty columns="5" title="No Classes Yet" icon="ti-school-off" />
        @endforelse
        </tbody>
    </x-directory-table>
    @php($running = $classes->whereNull('closed_at')->filter(fn ($class) => $class->ends_on->gte(today())))
    <section class="card"><div class="card-header"><h2 class="fs-17 mb-0">My Timetable</h2></div><div class="card-body p-0">@include('teaching::partials.week', ['slots' => $running->flatMap->slots, 'link' => fn ($id) => route('student.classes.show', $id)])</div></section>
</div>
@endsection
