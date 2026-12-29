@extends('dashboards.workspace', ['heading' => 'Administrator Dashboard'])
@section('panels')
<div class="dash-kpis">
    @include('dashboards.partials.office-kpis')
    <x-dashboard.kpi-card label="Open Inquiries" :value="$openInquiries ?? null" icon="clipboard-list" tone="amber" :href="$link('admission-inquiries.index')" :hint="isset($pendingDocs) ? number_format($pendingDocs).' students with missing documents' : null" />
    <x-dashboard.kpi-card label="Open Support Tickets" :value="$ticketCount ?? null" icon="messages" tone="indigo" :href="$link('admin.support-tickets.index')" />
</div>
@include('dashboards.partials.overview')
<div class="row">
    <div class="col-lg-6 col-xl-4"><x-dashboard.calendar-widget :data="$calendar" /></div>
    <div class="col-lg-6 col-xl-4"><x-dashboard.noticeboard-widget :items="$noticeboard" :all="$link('admin.announcements.index')" /></div>
    <div class="col-xl-4">
        @isset($letters)
            @include('dashboards.partials.letters', ['items' => $letters, 'headingText' => 'Recent Official Correspondence'])
        @else
            @include('dashboards.partials.intake')
        @endisset
    </div>
</div>
<div class="row">
    @isset($registrations)
        <div class="col-xl-7">
            @include('dashboards.partials.table', ['titleText' => 'Recent Registrations', 'columns' => ['Student', 'Roll No.', 'Date', 'Status'], 'all' => $link('registrations.index'),
                'rows' => collect($registrations)->map(fn ($r) => [[$r[1], $link('registrations.show', $r[0])], $r[2], $r[3], Str::headline($r[4])])])
        </div>
    @endisset
    @isset($tickets)
        <div class="col-xl-5">
            @include('dashboards.partials.table', ['titleText' => 'Open Support Tickets', 'columns' => ['Ticket', 'Subject', 'Status'], 'all' => $link('admin.support-tickets.index'),
                'rows' => $tickets->map(fn ($t) => [[$t->ticket_number, $link('admin.support-tickets.show', $t->id)], Str::limit($t->subject, 40), Str::headline($t->status)])])
        </div>
    @endisset
</div>
@isset($letters)
    @include('dashboards.partials.intake')
@endisset
@endsection
