@extends('layouts.app')
@section('title', 'Roll Number Slips')
@section('page-title', 'Exams')

@section('content')
@php($released = $exam->slips_released_at !== null)
<div class="content">
    <x-page-header title="Roll Number Slips" :subtitle="$exam->title">
        <x-slot:actions>
            @if ($released && $slips->where('held', false)->isNotEmpty())<a href="{{ route('examinations.exams.slips.print', $exam) }}" target="_blank" class="btn btn-outline-primary"><i class="ti ti-printer me-2" aria-hidden="true"></i>Print All Slips</a>@endif
            @unless ($exam->published_at)<form method="POST" action="{{ route('examinations.exams.slips.release', $exam) }}">@csrf @method('PUT')<input type="hidden" name="on" value="{{ $released ? 0 : 1 }}"><button type="submit" class="btn {{ $released ? 'btn-outline-danger' : 'btn-primary' }}">{{ $released ? 'Withdraw Slips' : 'Release Slips' }}</button></form>@endunless
            <a href="{{ route('examinations.exams.show', $exam) }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Exam</a>
        </x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <x-directory-table title="Students" description="A slip is held while Finance blocks the student for unpaid fees. Finance can clear a student in Fee Clearance." :records="$slips" record-label="student">
        <thead><tr><th scope="col">Student</th><th scope="col">Roll Number</th><th scope="col">Papers</th><th scope="col">Slip</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($slips as $id => $slip)
            <tr>
                <td><span class="fw-bold">{{ $slip->student->name }}</span><span class="d-block small text-muted">{{ $slip->student->college_roll_number ?? '—' }}</span></td><td>{{ $slip->student->roll_no ?? '—' }}</td><td>{{ $slip->papers->count() }}</td>
                <td><x-status-badge :active="$slip->held ? false : ($released ? true : null)" :label="$slip->held ? 'Held for Unpaid Fees' : ($released ? 'Released' : 'Not Released')" /></td>
                <td class="text-end"><div class="action-group">@if ($released && ! $slip->held)<a href="{{ route('examinations.exams.slips.print', [$exam, $id]) }}" target="_blank" class="action-btn" title="Print Slip" aria-label="Print Slip"><i class="ti ti-printer" aria-hidden="true"></i></a>@endif</div></td>
            </tr>
        @empty
            <x-directory-empty columns="5" title="No Students in This Exam" icon="ti-users-off" />
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection
