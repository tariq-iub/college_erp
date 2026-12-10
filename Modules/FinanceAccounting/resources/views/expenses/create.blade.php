@extends('layouts.app')
@section('title','Record Expense')
@section('content')
<div class="content"><x-page-header title="Record Expense"><x-slot:actions><a href="{{ route('finance.expenses.index') }}" class="btn btn-outline-secondary">Back to Expenses</a></x-slot:actions></x-page-header>@include('partials.alerts')
<form class="card" method="POST" action="{{ route('finance.expenses.store') }}">@csrf<div class="card-header"><h2 class="fs-17 mb-0">Expense Details</h2></div><div class="card-body"><div class="row g-3">
<div class="col-md-6"><label class="form-label" for="expense_date">Date</label><input class="form-control" type="date" name="expense_date" id="expense_date" value="{{ old('expense_date',now()->toDateString()) }}" required></div>
<div class="col-md-6"><label class="form-label" for="expense_head_id">Expense Head</label><select id="expense_head_id" name="expense_head_id" class="form-select erp-select2" required><option value="">Select Expense Head</option>@foreach($heads as $head)<option value="{{ $head->id }}" @selected((string)old('expense_head_id')===(string)$head->id)>{{ $head->code }} — {{ $head->name }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label" for="vendor_id">Vendor</label><select id="vendor_id" name="vendor_id" class="form-select erp-select2" required><option value="">Select Vendor</option>@foreach($vendors as $vendor)<option value="{{ $vendor->id }}" @selected((string)old('vendor_id')===(string)$vendor->id)>{{ $vendor->code }} — {{ $vendor->name }}</option>@endforeach</select><a href="{{ route('finance.vendors.index') }}" class="small">Manage Vendors</a></div>
<div class="col-md-6"><label class="form-label" for="bill_reference">Bill / Invoice Reference</label><input class="form-control" id="bill_reference" name="bill_reference" value="{{ old('bill_reference') }}" maxlength="255"></div>
<div class="col-md-6"><label class="form-label" for="amount">Amount</label><input class="form-control" type="number" min="1" step="1" max="9999999999" id="amount" name="amount" value="{{ old('amount') }}" required></div>
<div class="col-md-6"><label class="form-label" for="due_date">Due Date</label><input class="form-control" type="date" id="due_date" name="due_date" value="{{ old('due_date') }}"></div>
<div class="col-12"><label class="form-label" for="narration">Narration</label><textarea class="form-control" id="narration" name="narration" required>{{ old('narration') }}</textarea></div>
</div></div><div class="card-footer d-flex justify-content-end gap-2"><button class="btn btn-primary">Record Expense</button><a class="btn btn-outline-secondary" href="{{ route('finance.expenses.index') }}">Cancel</a></div></form></div>
@endsection
@push('css')<link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">@endpush
@push('scripts')<script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}"></script><script>$(function () { $('.erp-select2').select2({selectionCssClass:'form-select erp-select2-selection',dropdownCssClass:'erp-select2-dropdown',width:'100%'}); });</script>@endpush
