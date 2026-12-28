@extends('layouts.app')
@section('title','Student Dashboard')
@section('page-title','Student Dashboard')
@section('content')
@if(!$student)
    <div class="content"><x-page-header title="Student Dashboard" />
        <div class="card"><div class="card-body">Your student profile is not linked yet. Contact Admissions for help.</div></div>
    </div>
@else
<div class="content"><x-page-header title="Student Dashboard" subtitle="Your academic and financial information at a glance." />
@if($unreadAnnouncements->isNotEmpty())
<div class="alert alert-info border-0 shadow-sm d-flex flex-wrap align-items-center gap-3 mb-4" role="alert">
    <span class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center p-2"><i class="ti ti-bell-ringing fs-3" aria-hidden="true"></i></span>
    <div class="flex-grow-1">
        <strong>You have {{ $unreadAnnouncements->count() }} new News / Announcement(s)</strong>
        <p class="mb-0 small text-secondary">Review the latest updates shared by your institute.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('student.announcements.index') }}" class="btn btn-sm btn-primary"><i class="ti ti-megaphone me-1" aria-hidden="true"></i>View All News &amp; Announcements</a>
    </div>
</div>
@endif
<div class="card mb-4"><div class="card-body d-flex flex-wrap align-items-center gap-3">
@if($student->getFirstMediaUrl())<img src="{{ $student->getFirstMediaUrl() }}" alt="" class="rounded-circle object-fit-cover" width="72" height="72">@else<span class="rounded-circle bg-light p-3"><i class="ti ti-user fs-2"></i></span>@endif
<div><h2 class="fs-20 mb-1">Welcome, {{ $student->first_name }} {{ $student->last_name }}</h2><p class="text-secondary mb-0">{{ $registration?->college_roll_number ?: 'Roll Number Not Assigned' }} · {{ $program ?: 'No Program Assigned' }} · {{ $session ?: 'No Session Assigned' }}</p><small class="text-secondary">Enrollment: {{ ucfirst($registration?->status ?? 'not registered') }} · {{ $semester ? 'Semester '.$semester->number.($semester->section ? ' · Section '.$semester->section : '') : 'Current semester not recorded' }}</small></div></div></div>
@include('dashboards.partials.metrics',['metrics'=>[
    ['Total Billed',format_currency($summary['billed']),'receipt','cyan'],
    ['Total Paid',format_currency($summary['paid']),'checks','mint'],
    ['Net Pending Fee',format_currency($summary['balance']),'wallet',$summary['balance'] > 0 ? 'coral' : 'mint'],
    ['Courses / Credits',count($courses).' / '.array_sum(array_column($courses,'credits')),'books','cyan'],
    ['Documents',$uploaded.'/'.$required,'files','violet'],
    ['Unpaid Challans',$unpaidCount,'clock','coral'],['Open Support Tickets',$openTickets,'messages','cyan'],
]])
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h2 class="fs-17 mb-0">Study Plan Snapshot</h2>
        <a href="{{ route('my-account.show') }}">My Account</a>
    </div>
    <div class="card-body">
        <div class="d-flex flex-wrap gap-2 mb-3">
            @forelse(array_slice($courses,0,5) as $course)
                <span class="badge bg-primary-subtle text-primary text-wrap">Semester {{ $course['semester'] }} · {{ $course['title'] }}</span>
            @empty
                <span class="text-secondary">No study plan assigned.</span>
            @endforelse
        </div>
        @if($test)
            Latest admission test · {{ $test['test_title'] }} <strong>{{ $test['obtained_marks'] }}/{{ $test['total_marks'] }}</strong>
        @endif
        <a class="ms-2" href="{{ route('student.results') }}">View Results</a>
    </div>
</div>
<div class="row g-4"><div class="col-lg-7"><div class="card mb-4"><div class="card-header d-flex justify-content-between"><h2 class="fs-17 mb-0">Unpaid Challans</h2><a href="{{ route('student.challans.index') }}">View All</a></div><div class="card-body">@forelse($unpaid as $challan)<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 border-bottom py-2"><div><strong>{{ $challan->challan_no }}</strong><div class="small text-secondary">Due {{ format_date($challan->due_date) }} · {{ format_currency($challan->balance) }}</div></div><div class="d-flex gap-2"><a class="btn btn-sm btn-outline-primary" href="{{ route('student.challans.print',$challan->id) }}">Print</a><a class="btn btn-sm btn-outline-primary" href="{{ route('student.challans.download',$challan->id) }}">Download PDF</a></div></div>@empty<p class="text-secondary mb-0">No unpaid challans.</p>@endforelse</div></div>
<div class="card"><div class="card-header d-flex justify-content-between"><h2 class="fs-17 mb-0">Recent Ledger Activity</h2><a href="{{ route('student.ledger') }}">View Full Ledger</a></div><div class="card-body">@forelse($recent as $line)<div class="d-flex justify-content-between border-bottom py-2"><span>{{ $line->narration }}</span><span>{{ $line->debit ? '+' : '−' }}{{ format_currency($line->debit ?: $line->credit) }}</span></div>@empty<p class="text-secondary mb-0">No ledger activity yet.</p>@endforelse</div></div></div>
<div class="col-lg-5"><div class="card mb-4"><div class="card-header"><h2 class="fs-17 mb-0">Financial Summary</h2></div><ul class="list-group list-group-flush"><li class="list-group-item d-flex justify-content-between"><span>Total Billed</span><strong>{{ format_currency($summary['billed']) }}</strong></li><li class="list-group-item d-flex justify-content-between"><span>Total Paid &amp; Discounts</span><strong>{{ format_currency($summary['credited']) }}</strong></li><li class="list-group-item d-flex justify-content-between"><span>Net Pending Balance</span><strong class="{{ $summary['balance']>0?'text-danger':'text-success' }}">{{ format_currency($summary['balance']) }}</strong></li></ul></div>
<div class="card"><div class="card-header"><h2 class="fs-17 mb-0">Quick Actions &amp; Recent Tickets</h2></div><div class="card-body"><div class="d-flex flex-wrap gap-2 mb-3">@if($latestChallan)<a class="btn btn-outline-primary btn-sm" href="{{ route('student.challans.download',$latestChallan) }}">Download Latest Challan</a>@endif<a class="btn btn-outline-primary btn-sm" href="{{ route('student.study-plan') }}">View Study Plan</a><a class="btn btn-outline-primary btn-sm" href="{{ route('student.announcements.index') }}">News &amp; Announcements</a><a class="btn btn-primary btn-sm" href="{{ route('student.tickets.create') }}">Open a Support Ticket</a></div>@forelse($tickets as $ticket)<div class="border-top py-2"><a href="{{ route('student.tickets.show',$ticket) }}">{{ $ticket->subject }}</a><span class="text-secondary small"> · {{ Str::headline($ticket->status) }}</span></div>@empty<p class="text-secondary mb-0">No support tickets yet.</p>@endforelse</div></div></div></div></div>
@if($unreadAnnouncements->isNotEmpty())
    @include('student-portal.announcements.partials.popup-modal', ['unreadAnnouncements' => $unreadAnnouncements])
@endif
@endif
@endsection
