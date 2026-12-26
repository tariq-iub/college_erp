@extends('layouts.app')
@section('title', 'Edit Class')
@section('page-title', 'Class Allocation')

@section('content')
<div class="content">
    <x-page-header :title="$detail->code.' — '.$detail->title" :subtitle="collect([$detail->group, $detail->program, $detail->session, $studentCount.' '.Str::plural('student', $studentCount)])->join(' · ')">
        <x-slot:actions>
            @if (auth()->user()->canAccessRoute('teaching.my.show'))<a href="{{ route('teaching.my.show', $class) }}" class="btn btn-outline-primary">Open Class</a>@endif
            <a href="{{ route('teaching.classes.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Classes</a>
        </x-slot:actions>
    </x-page-header>
    @include('partials.alerts')

    <form method="POST" action="{{ route('teaching.classes.update', $class) }}" class="card mb-4">
        @csrf @method('PUT')
        <div class="card-header"><h2 class="fs-17 mb-0">Teacher and Dates</h2></div>
        <div class="card-body"><fieldset class="row g-3" @disabled($class->closed_at)>
            <div class="col-md-6"><label class="form-label" for="teacher_id">Teacher <span class="text-danger">*</span></label><select id="teacher_id" name="teacher_id" class="form-select" required>@foreach ($teachers as $id => $name)<option value="{{ $id }}" @selected((int) old('teacher_id', $class->teacher_id) === $id)>{{ $name }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label" for="starts_on">First Day <span class="text-danger">*</span></label><input type="date" id="starts_on" name="starts_on" value="{{ old('starts_on', $class->starts_on->toDateString()) }}" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label" for="ends_on">Last Day <span class="text-danger">*</span></label><input type="date" id="ends_on" name="ends_on" value="{{ old('ends_on', $class->ends_on->toDateString()) }}" class="form-control" required></div>
        </fieldset></div>
        <div class="card-footer text-end"><button type="submit" class="btn btn-primary" @disabled($class->closed_at)><i class="ti ti-device-floppy me-2" aria-hidden="true"></i>Save Class</button></div>
    </form>

    <x-directory-table title="Weekly Periods" :records="$class->slots" record-label="period" class="mb-4">
        <thead><tr><th scope="col">Day</th><th scope="col">Time</th><th scope="col">Room</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($class->slots as $slot)
            <tr>
                <td class="fw-bold">{{ \Modules\Teaching\Models\ClassSlot::DAYS[$slot->weekday] }}</td><td>{{ format_time($slot->starts_at) }} – {{ format_time($slot->ends_at) }}</td><td>{{ $slot->room ?? '—' }}</td>
                <td class="text-end"><div class="action-group">@unless ($class->closed_at)<form method="POST" action="{{ route('teaching.classes.slots.destroy', [$class, $slot]) }}" data-confirm-delete="Remove this period from the timetable?">@csrf @method('DELETE')<button type="submit" class="action-btn action-danger" title="Remove Period" aria-label="Remove Period"><i class="ti ti-trash" aria-hidden="true"></i></button></form>@endunless</div></td>
            </tr>
        @empty
            <x-directory-empty columns="4" title="No Periods Scheduled" icon="ti-calendar-off" />
        @endforelse
        </tbody>
    </x-directory-table>

    @unless ($class->closed_at)
        <form method="POST" action="{{ route('teaching.classes.slots.store', $class) }}" class="card mb-4">
            @csrf
            <div class="card-header"><h2 class="fs-17 mb-1">Add Period</h2><p class="small text-muted mb-0">A period is refused if the teacher, the room, or a student of this class is already busy then.</p></div>
            <div class="card-body"><div class="row g-3">
                <div class="col-md-3"><label class="form-label" for="weekday">Day <span class="text-danger">*</span></label><select id="weekday" name="weekday" class="form-select" required>@foreach (\Modules\Teaching\Models\ClassSlot::DAYS as $number => $day)<option value="{{ $number }}" @selected((int) old('weekday') === $number)>{{ $day }}</option>@endforeach</select></div>
                <div class="col-md-3"><label class="form-label" for="starts_at">Starts At <span class="text-danger">*</span></label><input type="time" id="starts_at" name="starts_at" value="{{ old('starts_at') }}" class="form-control @error('starts_at') is-invalid @enderror" required></div>
                <div class="col-md-3"><label class="form-label" for="ends_at">Ends At <span class="text-danger">*</span></label><input type="time" id="ends_at" name="ends_at" value="{{ old('ends_at') }}" class="form-control @error('ends_at') is-invalid @enderror" required></div>
                <div class="col-md-3"><label class="form-label" for="room">Room</label><input id="room" name="room" maxlength="50" value="{{ old('room') }}" class="form-control"></div>
            </div></div>
            <div class="card-footer text-end"><button type="submit" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Add Period</button></div>
        </form>
    @endunless

    <section class="card">
        <div class="card-header d-flex justify-content-between align-items-center"><h2 class="fs-17 mb-0">Class Status</h2><x-status-badge :active="$class->closed_at === null" :label="$class->closed_at ? 'Closed' : 'Open'" /></div>
        <div class="card-body">{{ $class->closed_at ? 'Attendance, materials, and marks can be viewed but not changed.' : 'Close the class when its work is finished. Attendance, materials, and marks can then be viewed but not changed.' }}</div>
        <div class="card-footer d-flex justify-content-end gap-2">
            @unless ($class->closed_at)<form method="POST" action="{{ route('teaching.classes.destroy', $class) }}" data-confirm-delete="Delete this class and its timetable periods? This cannot be undone." data-confirm-title="Delete Class?" data-confirm-button="Delete Class">@csrf @method('DELETE')<button type="submit" class="btn btn-outline-danger">Delete Class</button></form>@endunless
            <form method="POST" action="{{ route('teaching.classes.status', $class) }}">@csrf @method('PUT')<input type="hidden" name="closed" value="{{ $class->closed_at ? 0 : 1 }}"><button type="submit" class="btn btn-primary">{{ $class->closed_at ? 'Reopen Class' : 'Close Class' }}</button></form>
        </div>
    </section>
</div>
@endsection
