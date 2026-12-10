@extends('layouts.app')
@section('title', 'Expense Head Details')
@section('content')
<div class="content">
    <x-page-header title="Expense Head Details"><x-slot:actions><a href="{{ route('expense-heads.index') }}" class="btn btn-outline-secondary">Back to Expense Heads</a></x-slot:actions></x-page-header>
    @include('partials.alerts')
    <div class="card"><div class="card-header"><h2 class="fs-17 mb-0">{{ $item->name }}</h2></div><div class="card-body"><dl class="row mb-0">
        <dt class="col-sm-3 mb-3">Code</dt><dd class="col-sm-9 mb-3">{{ $item->code }}</dd>
        <dt class="col-sm-3 mb-3">Category</dt><dd class="col-sm-9 mb-3">{{ $item->category ?: '—' }}</dd>
        <dt class="col-sm-3 mb-3">Description</dt><dd class="col-sm-9 mb-3">{{ $item->description ?: '—' }}</dd>
        <dt class="col-sm-3 mb-3">Ledger Account</dt><dd class="col-sm-9 mb-3">{{ $item->ledgerAccount?->code ?: '—' }} @if($item->ledgerAccount) — {{ $item->ledgerAccount->name }} @endif</dd>
        <dt class="col-sm-3">Status</dt><dd class="col-sm-9 mb-0"><x-status-badge :active="$item->is_active" /></dd>
    </dl></div><div class="card-footer"><a href="{{ route('expense-heads.edit', $item) }}" class="btn btn-primary">Edit Expense Head</a></div></div>
</div>
@endsection
