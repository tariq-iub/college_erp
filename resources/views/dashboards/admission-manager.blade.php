@extends('dashboards.workspace',['heading'=>'Admissions Dashboard'])
@section('panels')
@include('dashboards.partials.metrics',['metrics'=>[
    ['Students',$students ?? null,'users','cyan'],['Registrations This Month',$new ?? null,'calendar','mint'],
    ['Incomplete Documents',$pendingDocs ?? null,'files','coral'],['Tests Conducted',$tests ?? null,'clipboard','violet'],
    ['Confirmed Admissions',$confirmed ?? null,'check','mint'],
]])
@include('dashboards.partials.intake')
@isset($missing)
<div class="row">
    <div class="col-xl-5">
        @include('dashboards.partials.table',['titleText'=>'Incomplete Documents','columns'=>['Student','Uploaded','Review'],
            'rows'=>collect($missing)->map(fn($s)=>[$s['first_name'].' '.$s['last_name'],($s['uploaded'] ?? 0).'/'.$required,
                ['Documents',$link('students.documents.index',$s['id'])]])])
    </div>
    <div class="col-xl-7">
        @include('dashboards.partials.table',['titleText'=>'Recent Admission Tests','columns'=>['Student','Marks','Program'],
            'rows'=>collect($results)->map(fn($r)=>[[$r[1],$link('students.test-marks',$r[0])],$r[2],$r[3]])])
    </div>
</div>
@endisset
@endsection
