@extends('dashboards.workspace',['heading'=>'Accounts Dashboard'])
@section('panels')
@include('dashboards.partials.metrics',['metrics'=>[
    ['Today’s Collection',isset($today) ? format_currency($today) : null,'calendar','mint'],
    ['Month to Date',isset($month) ? format_currency($month) : null,'chart-bar','cyan'],
    ['Paid Challans · '.($paidCount ?? 0),isset($collected) ? format_currency($collected) : null,'checks','mint'],
    ['Pending · '.($pendingCount ?? 0),isset($pending) ? format_currency($pending) : null,'clock','violet'],
    ['Overdue',isset($overdue) ? format_currency($overdue) : null,'alert-circle','coral'],
    ['Net Receivables',isset($balance) ? format_currency($balance) : null,'wallet','cyan'],
]])
@isset($groups)
<div class="row">
    @foreach(['Collection by Program'=>$groups,'Challan Amounts'=>[['Paid',$collected],['Pending Within Term',$pending-$overdue],['Overdue',$overdue]]] as $caption=>$series)
        <div class="col-xl-6"><div class="card">
            <div class="card-header"><h2 class="fs-17 mb-0">{{ $caption }}</h2></div>
            <div class="card-body">
                @php($total = max(1,collect($series)->sum(1)))
                @forelse($series as [$label,$amount])
                    <div class="d-flex justify-content-between gap-2 mb-1"><span>{{ $label }}</span><strong class="text-nowrap">{{ format_currency($amount) }}</strong></div>
                    <div class="progress mb-3"><div class="progress-bar bg-{{ ['success','primary','danger'][$loop->index%3] }}" style="width:{{ 100*$amount/$total }}%"></div></div>
                @empty
                    <p class="text-secondary">No payments recorded.</p>
                @endforelse
            </div>
        </div></div>
    @endforeach
</div>
@include('dashboards.partials.table',['titleText'=>'Challans for Follow-Up','columns'=>['Challan','Student','CNIC','Balance','Due Date','Payment'],
    'rows'=>collect($followUp)->map(fn($r)=>[[$r[1].' · Print',$link('challans.print',$r[0])],$r[2],$r[3],format_currency($r[4]),
        ($r[5] && $r[5]<today()->toDateString() ? 'Overdue · ' : '').format_date($r[5]),
        $r[6] && $r[7] && $link('finance.ledgers.challans.payment',[$r[6],$r[0]]) ? ['Mark Paid',$link('finance.ledgers.challans.payment',[$r[6],$r[0]])] : '—'])])
@include('dashboards.partials.table',['titleText'=>'Recent Paid Challans','columns'=>['Challan','Student','Collected','Payment Date'],
    'rows'=>collect($settled)->map(fn($r)=>[[$r[1],$link('challans.print',$r[0])],$r[2],format_currency($r[4]),format_date($r[5])])])
@endisset
@isset($entries)
@include('dashboards.partials.table',['titleText'=>'Latest Posted Student Journals','columns'=>['Entry','Date','Narration','Debit','Credit'],
    'rows'=>collect($entries)->map(fn($e)=>[$e['entry_number'],format_date($e['entry_date']),$e['narration'],format_currency($e['lines_sum_debit']),format_currency($e['lines_sum_credit'])])])
@endisset
@endsection
