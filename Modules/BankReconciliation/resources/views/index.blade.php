@extends('layouts.app')
@section('title', 'Bank Reconciliation')
@section('page-title', 'Bank Reconciliation')

@section('content')
<div class="content">
    <x-page-header title="Bank Reconciliation" subtitle="Compare each bank statement with the payments and deposits recorded in Finance." />
    @include('partials.alerts')
    @if ($unassigned->count)<div class="alert alert-info">{{ number_format($unassigned->count) }} paid {{ Str::plural('challan', $unassigned->count) }}, worth {{ format_currency($unassigned->amount) }}, {{ $unassigned->count === 1 ? 'has' : 'have' }} no bank recorded, so {{ $unassigned->count === 1 ? 'it' : 'they' }} cannot be matched. Choose the bank when marking a challan as paid.</div>@endif
    <form method="POST" action="{{ route('bank-reconciliation.store') }}" class="card mb-4">
        @csrf
        <div class="card-header"><h2 class="fs-17 mb-0">Add Bank Statement</h2></div>
        <div class="card-body"><div class="row g-3">
            <div class="col-md-4"><label class="form-label" for="bank_id">Bank <span class="text-danger">*</span></label><select id="bank_id" name="bank_id" class="form-select @error('bank_id') is-invalid @enderror" required><option value="">Select Bank</option>@foreach ($banks as $id => $name)<option value="{{ $id }}" @selected((int) old('bank_id') === $id)>{{ $name }}</option>@endforeach</select></div>
            @foreach ([['starts_on', 'First Day', 'date'], ['ends_on', 'Last Day', 'date'], ['opening_balance', 'Opening Balance', 'number'], ['closing_balance', 'Closing Balance', 'number']] as [$field, $label, $type])
                <div class="col-md-2"><label class="form-label" for="{{ $field }}">{{ $label }} <span class="text-danger">*</span></label><input type="{{ $type }}" id="{{ $field }}" name="{{ $field }}" @if ($type === 'number') step="0.01" @else max="{{ today()->toDateString() }}" @endif value="{{ old($field) }}" class="form-control @error($field) is-invalid @enderror" required></div>
            @endforeach
        </div></div>
        <div class="card-footer text-end"><button type="submit" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Add Statement</button></div>
    </form>
    <x-directory-table title="Statement Directory" :records="$statements" record-label="statement">
        <thead><tr><th scope="col">Bank</th><th scope="col">Period</th><th scope="col">Closing Balance</th><th scope="col">Lines</th><th scope="col">Status</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($statements as $statement)
            <tr>
                <td class="fw-bold">{{ $bankNames[$statement->bank_id] ?? 'Bank' }}</td><td class="text-nowrap">{{ format_date($statement->starts_on) }}<span class="d-block small text-muted">to {{ format_date($statement->ends_on) }}</span></td><td>{{ format_currency($statement->closing_balance) }}</td><td>{{ $statement->lines_count }}</td>
                <td><x-status-badge :active="$statement->closed_at ? true : null" :label="$statement->closed_at ? 'Reconciled' : ($statement->lines_count ? $statement->open_count.' to Match' : 'No Lines')" /></td>
                <td class="text-end"><div class="action-group"><a href="{{ route('bank-reconciliation.show', $statement) }}" class="action-btn" title="Open Statement" aria-label="Open Statement"><i class="ti ti-eye" aria-hidden="true"></i></a></div></td>
            </tr>
        @empty
            <x-directory-empty columns="6" title="No Bank Statements Yet" icon="ti-building-bank" />
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection
