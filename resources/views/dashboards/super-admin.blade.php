@extends('dashboards.workspace',['heading'=>'Super Administrator Dashboard'])
@section('panels')
@include('dashboards.partials.metrics',['metrics'=>[
    ['Active Students',$activeStudents,'users','mint'],['Sessions / Programs',$sessions.' / '.count($offers),'school','cyan'],
    ['Fees Collected',format_currency($collected),'cash','mint'],['Net Receivables',format_currency($balance),'wallet','coral'],
    ['Active Users / Roles',$users.' / '.$roles,'shield','violet'],['Letters Sent',$sent,'mail','cyan'],
]])
<div class="row">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header"><h2 class="fs-17 mb-0">Fee Collections & Closing Receivables</h2></div>
            <div class="card-body">
                <div class="small mb-3"><span class="text-success">■ Collected</span> · <span class="text-primary">■ Receivable</span></div>
                <div>
                    <canvas role="img" aria-label="Monthly collections and closing receivables"
                        data-collection-trend="{{ json_encode($trend) }}" data-currency="{{ setting('currency_symbol','PKR') }}"
                        data-position="{{ setting('currency_position','left') }}"></canvas>
                </div>
                <div>
                @php($peak = max(1,collect($trend)->max(1),collect($trend)->max(2)))
                @foreach($trend as [$month,$received,$due])
                    <div class="row align-items-center mb-2">
                        <div class="col-sm-2 fw-semibold">{{ $month }}</div>
                        <div class="col-sm-10">
                            @foreach(['success'=>$received,'primary'=>$due] as $color=>$value)
                                <div class="d-flex align-items-center gap-3">
                                    <div class="progress flex-grow-1"><div class="progress-bar bg-{{ $color }}" style="width:{{ max(0,100*$value/$peak) }}%"></div></div>
                                    <span class="small text-{{ $color }}">{{ format_currency($value) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card">
            <div class="card-header"><h2 class="fs-17 mb-0">Institution & System</h2></div>
            <dl class="card-body">
                @foreach(['Institution'=>$institution,'Active Session'=>$current,'Email Settings'=>$mail,'Page Size'=>setting('rows_per_page',15)] as $key=>$val)
                    <dt class="small text-secondary">{{ $key }}</dt><dd class="fw-semibold mb-3">{{ $val ?: 'Not configured' }}</dd>
                @endforeach
            </dl>
        </div>
    </div>
</div>
@include('dashboards.partials.intake')
@include('dashboards.partials.table',['titleText'=>'Recent Activity','columns'=>['Actor','Event','Subject','Recorded'],
    'rows'=>$activities->map(fn($a)=>[$a->causer?->name ?? 'System',$a->event ?: $a->description,
        $a->subject_type ? class_basename($a->subject_type).' #'.$a->subject_id : '—', format_date($a->created_at).' · '.format_time($a->created_at)])])
@endsection
@push('scripts')
<script src="{{ asset('assets/plugins/chartjs/chart.min.js') }}"></script>
<script src="{{ asset('assets/js/dashboard-trend.js') }}"></script>
@endpush
