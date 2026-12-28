@extends('dashboards.workspace',['heading'=>'Teacher Dashboard'])
@section('panels')
@isset($classes)
@include('dashboards.partials.metrics',['metrics'=>[
    ['Active Sessions',$sessions,'calendar','cyan'],['Active Programs',$programs,'school','mint'],
    ['Study Plan Courses',$planned,'book','cyan'],
    ['Assigned Courses',$assigned,'books','violet'],['Enrolled Students',$learners,'users','mint'],
]])
@include('dashboards.partials.table',['titleText'=>'My Current Teaching Load','columns'=>['Program','Session','Semester','Course','Students'],'rows'=>$classes])
@include('dashboards.partials.table',['titleText'=>'My Programs & Study Plans','columns'=>['Program','Session','Mapped Courses'],'rows'=>$plans])
@endisset
@endsection
