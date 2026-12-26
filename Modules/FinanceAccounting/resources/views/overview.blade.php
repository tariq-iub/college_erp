@extends('layouts.app')
@section('title', 'Finance Overview')
@section('page-title', 'Finance')

@section('content')
@php
    $link = fn (string $route, array $parameters = []) => auth()->user()->canAccessRoute($route) ? route($route, $parameters) : null;
    $groups = [
        'This Month' => [['Fees Collected', format_currency($figures->collected), null, null], ['Income', format_currency($figures->income), null, null], ['Expenses', format_currency($figures->expense), $link('finance.expenses.index'), 'View Expenses']],
        'As of Today' => [['Bank and Cash', format_currency($figures->cash), $link('finance.banks.index'), 'View Banks'], ['Owed by Students', format_currency($figures->receivable), $link('finance.ledgers.index'), 'View Ledgers'], ['Owed by the College', format_currency($figures->payable), $link('finance.vendors.index'), 'View Vendors']],
        'Needs Attention' => [['Unpaid Challans', number_format($figures->unpaid_challans), $link('challans.index', ['status' => 'unpaid']), 'View Challans'], ['Overdue Challans', number_format($figures->overdue_challans).' · '.format_currency($figures->overdue_amount), $link('challans.index', ['status' => 'unpaid', 'due_to' => today()->subDay()->toDateString()]), 'View Overdue'], ['Unpaid Bills', number_format($figures->unpaid_expenses), $link('finance.expenses.index', ['status' => 'unpaid']), 'View Bills']],
    ];
@endphp
<div class="content">
    <x-page-header title="Finance Overview" subtitle="Figures come from posted ledger entries." />
    @include('partials.alerts')
    @foreach ($groups as $heading => $cards)
        <section class="card mb-4">
            <div class="card-header"><h2 class="fs-17 mb-0">{{ $heading }}</h2></div>
            <div class="card-body"><div class="row g-4">
                @foreach ($cards as [$label, $value, $url, $action])
                    <div class="col-md-4"><small class="text-muted d-block">{{ $label }}</small><span class="fs-4 fw-bold d-block">{{ $value }}</span>@if ($url)<a href="{{ $url }}" class="small">{{ $action }}</a>@endif</div>
                @endforeach
            </div></div>
        </section>
    @endforeach
</div>
@endsection
