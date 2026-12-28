@extends('dashboards.workspace',['heading'=>'Administrator Dashboard'])
@section('panels')
@include('dashboards.partials.metrics',['metrics'=>[
    ['Enrolled Students',$enrolled ?? null,'users','mint'],
    ['Active Programs',isset($offers) ? count($offers) : null,'school','cyan'],
    ['Pending Admissions',$pendingApps ?? null,'clipboard','violet'],
    ['Missing Documents',$pendingDocs ?? null,'file','coral'],
    ['Drafts / Sent',isset($sent) ? "$drafts / $sent" : null,'mail','cyan'],
    ['Open Tickets',$ticketCount ?? null,'messages','violet'],
]])
@include('dashboards.partials.intake')
@isset($letters)
    @include('dashboards.partials.letters',['items'=>$letters,'headingText'=>'Recent Official Correspondence'])
@endisset
<div class="row">
    @isset($registrations)
    <div class="col-xl-7">
        @include('dashboards.partials.table',['titleText'=>'Recent Registrations','columns'=>['Student','Roll No.','Date','Status'],
            'rows'=>collect($registrations)->map(fn($r)=>[[$r[1],$link('registrations.show',$r[0])],$r[2],$r[3],Str::headline($r[4])])])
    </div>
    @endisset
    @isset($tickets)
    <div class="col-xl-5">
        @include('dashboards.partials.table',['titleText'=>'Open Support Tickets','columns'=>['Ticket','Subject','Status'],
            'rows'=>$tickets->map(fn($t)=>[[$t->ticket_number,$link('admin.support-tickets.show',$t->id)],$t->subject,Str::headline($t->status)])])
    </div>
    @endisset
</div>
@endsection
