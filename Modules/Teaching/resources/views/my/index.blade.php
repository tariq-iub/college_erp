@extends('layouts.app')
@section('title', 'My Classes')
@section('page-title', 'My Classes')

@section('content')
<div class="content">
    <x-page-header title="My Classes" subtitle="Attendance, materials, and assessments of the classes you teach." />
    @include('partials.alerts')
    @unless ($isTeacher)<div class="alert alert-info">Your account is not linked to an active employee. Ask the office to link it in the employee record.</div>@endunless

    <x-directory-table title="Classes" :records="$classes" record-label="class" class="mb-4">
        <thead><tr><th scope="col">Course</th><th scope="col">Students</th><th scope="col">Lectures Held</th><th scope="col">Dates</th><th scope="col">Status</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($classes as $class)
            @php($detail = $details[$class->id])
            <tr>
                <td><span class="fw-bold">{{ $detail->code }}</span><span class="d-block small text-muted">{{ $detail->title }}</span></td>
                <td>{{ $detail->group }}<span class="d-block small text-muted">{{ $detail->program }}, {{ $detail->session }}</span></td>
                <td>{{ $class->lectures_count }}</td>
                <td class="text-nowrap">{{ format_date($class->starts_on) }}<span class="d-block small text-muted">to {{ format_date($class->ends_on) }}</span></td>
                <td><x-status-badge :active="$class->closed_at === null" :label="$class->closed_at ? 'Closed' : 'Open'" /></td>
                <td class="text-end"><div class="action-group">
                    @unless ($class->closed_at)<a href="{{ route('teaching.my.lectures.create', $class) }}" class="action-btn" title="Take Attendance" aria-label="Take Attendance"><i class="ti ti-checklist" aria-hidden="true"></i></a>@endunless
                    <a href="{{ route('teaching.my.show', $class) }}" class="action-btn" title="Open Class" aria-label="Open Class"><i class="ti ti-eye" aria-hidden="true"></i></a>
                </div></td>
            </tr>
        @empty
            <x-directory-empty columns="6" title="No Classes Allocated" icon="ti-school-off" />
        @endforelse
        </tbody>
    </x-directory-table>
    @php($open = $classes->whereNull('closed_at')->filter(fn ($class) => $class->ends_on->gte(today())))
    <section class="card"><div class="card-header"><h2 class="fs-17 mb-0">My Timetable</h2></div><div class="card-body p-0">@include('teaching::partials.week', ['slots' => $open->flatMap->slots, 'link' => fn ($id) => route('teaching.my.show', $id)])</div></section>
</div>
@endsection
