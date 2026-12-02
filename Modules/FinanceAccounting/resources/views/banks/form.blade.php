@extends('layouts.app')
@section('title', $bank->exists ? 'Edit Bank' : 'Add Bank')
@section('content')
<div class="content">
    <x-page-header :title="$bank->exists ? 'Edit Bank' : 'Add Bank'"><x-slot:actions><a href="{{ route('finance.banks.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Banks</a></x-slot:actions></x-page-header>
    @include('partials.alerts')
    <form class="card" method="POST" action="{{ $bank->exists ? route('finance.banks.update', $bank) : route('finance.banks.store') }}">@csrf @if($bank->exists) @method('PUT') @endif
        <div class="card-header"><h4 class="mb-0">Bank Account Details</h4></div>
        <div class="card-body"><div class="row g-3">
            @foreach(['bank_name' => 'Bank Name', 'branch_code' => 'Branch Code', 'account_title' => 'Account Title', 'account_number' => 'Account Number'] as $field => $label)
            <div class="col-md-6"><label class="form-label" for="{{ $field }}">{{ $label }} <span class="text-danger">*</span></label><input id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $bank->$field) }}" class="form-control @error($field) is-invalid @enderror" maxlength="255" required>@error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            @endforeach
            <div class="col-12"><label class="form-label" for="address">Address</label><textarea id="address" name="address" rows="2" class="form-control @error('address') is-invalid @enderror">{{ old('address', $bank->address) }}</textarea>@error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label class="form-label" for="is_collection_account">Collection Account</label><select id="is_collection_account" name="is_collection_account" class="form-select"><option value="0" @selected((string)old('is_collection_account', $bank->exists ? (int)$bank->is_collection_account : 0) === '0')>No</option><option value="1" @selected((string)old('is_collection_account', $bank->exists ? (int)$bank->is_collection_account : 0) === '1')>Yes</option></select></div>
            <div class="col-md-6"><label class="form-label" for="is_active">Active</label><select id="is_active" name="is_active" class="form-select"><option value="1" @selected((string)old('is_active', $bank->exists ? (int)$bank->is_active : 1) === '1')>Yes</option><option value="0" @selected((string)old('is_active', $bank->exists ? (int)$bank->is_active : 1) === '0')>No</option></select></div>
        </div></div>
        <div class="card-footer d-flex gap-2"><button type="submit" class="btn btn-primary">{{ $bank->exists ? 'Update Bank' : 'Save Bank' }}</button><a href="{{ route('finance.banks.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
    </form>
</div>
@endsection
