@extends('layouts.app')
@section('title', 'View Bank')
@section('content')
<div class="content">
    <x-page-header title="View Bank"><x-slot:actions><a href="{{ route('finance.banks.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Banks</a><a href="{{ route('finance.banks.edit', $bank) }}" class="btn btn-primary">Edit Bank</a></x-slot:actions></x-page-header>
    <div class="card"><div class="card-header"><h4 class="mb-0">Bank Account Details</h4></div><div class="card-body"><dl class="row mb-0">
        @foreach(['Bank Name' => $bank->bank_name, 'Branch Code' => $bank->branch_code, 'Address' => $bank->address ?: '—', 'Account Title' => $bank->account_title, 'Account Number' => $bank->account_number, 'Collection Account' => $bank->is_collection_account ? 'Yes' : 'No', 'Status' => $bank->is_active ? 'Active' : 'Inactive'] as $label => $value)
            <dt class="col-sm-3 mb-3">{{ $label }}</dt><dd class="col-sm-9 mb-3">{{ $value }}</dd>
        @endforeach
    </dl></div></div>
</div>
@endsection
