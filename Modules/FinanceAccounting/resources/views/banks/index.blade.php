@extends('layouts.app')
@section('title', 'Banks')
@section('page-title', 'Banks')
@section('content')
<div class="content">
    <x-page-header title="Banks" :show-deleted="true"><x-slot:actions><a href="{{ route('finance.banks.create') }}" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Add Bank</a></x-slot:actions></x-page-header>
    @include('partials.alerts')
    <x-directory-table title="Bank Directory" :records="$banks" record-label="bank">
        <x-slot:tools><x-directory-search :action="route('finance.banks.index')" placeholder="Search banks or accounts" /></x-slot:tools>
        <thead><tr><th scope="col">Bank Name</th><th scope="col">Branch Code</th><th scope="col">Account Title</th><th scope="col">Account Number</th><th scope="col">Address</th><th scope="col">Collection Account</th><th scope="col">Active</th><th scope="col" class="text-end">Created</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>@forelse($banks as $bank)
            <tr @class(['table-light' => $bank->trashed()])>
                <td>{{ $bank->bank_name }}</td><td>{{ $bank->branch_code }}</td><td>{{ $bank->account_title }}</td><td>{{ $bank->account_number }}</td><td>{{ $bank->address ?: '—' }}</td>
                <td><x-status-badge :active="$bank->is_collection_account" :label="$bank->is_collection_account ? 'Yes' : 'No'" /></td>
                <td>@if($bank->trashed())<x-status-badge label="Deleted" />@else
                    <div class="form-check form-switch"><input class="form-check-input bank-status-toggle" type="checkbox" role="switch" id="bank-status-{{ $bank->id }}" data-url="{{ route('finance.banks.status', $bank) }}" @checked($bank->is_active) aria-label="Active status for {{ $bank->bank_name }}"><label class="form-check-label" for="bank-status-{{ $bank->id }}">{{ $bank->is_active ? 'Active' : 'Inactive' }}</label></div>
                @endif</td>
                <td class="text-end text-nowrap">@if($bank->created_at)<span class="d-block">{{ $bank->created_at->format(setting('date_format', 'd-m-Y')) }}</span><span class="text-secondary small"><i class="ti ti-clock me-1" aria-hidden="true"></i>{{ $bank->created_at->format(setting('time_format', 'H:i')) }}</span>@else<span class="text-secondary">—</span>@endif</td>
                <td><div class="action-group">@if($bank->trashed())
                    <form method="POST" action="{{ route('finance.banks.restore', $bank->id) }}" data-confirm-restore="Restore this bank?">@csrf<button type="submit" class="action-btn action-success" title="Restore Bank" aria-label="Restore {{ $bank->bank_name }}"><i class="ti ti-restore" aria-hidden="true"></i></button></form>
                @else
                    <a href="{{ route('finance.banks.show', $bank) }}" class="action-btn" title="View Bank" aria-label="View {{ $bank->bank_name }}"><i class="ti ti-eye" aria-hidden="true"></i></a>
                    <a href="{{ route('finance.banks.edit', $bank) }}" class="action-btn" title="Edit Bank" aria-label="Edit {{ $bank->bank_name }}"><i class="ti ti-edit" aria-hidden="true"></i></a>
                    <form method="POST" action="{{ route('finance.banks.destroy', $bank) }}" data-confirm-delete="Delete this bank?">@csrf @method('DELETE')<button type="submit" class="action-btn action-danger" title="Delete Bank" aria-label="Delete {{ $bank->bank_name }}"><i class="ti ti-trash" aria-hidden="true"></i></button></form>
                @endif</div></td>
            </tr>
        @empty<x-directory-empty columns="9" title="No Banks Found" icon="ti-building-bank" />@endforelse</tbody>
    </x-directory-table>
</div>
@endsection
@push('scripts')
<script>
document.querySelectorAll('.bank-status-toggle').forEach((toggle) => {
    toggle.addEventListener('change', async () => {
        const desired = toggle.checked;
        toggle.disabled = true;
        try {
            const response = await fetch(toggle.dataset.url, {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ is_active: desired })
            });
            if (!response.ok) throw new Error('Unable to update the bank status. Please try again.');
            const result = await response.json();
            toggle.checked = result.is_active;
            document.querySelector(`label[for="${toggle.id}"]`).textContent = result.is_active ? 'Active' : 'Inactive';
            if (window.Swal) Swal.fire({ icon: 'success', title: 'Status Updated', text: result.message, timer: 1800, showConfirmButton: false });
        } catch (error) {
            toggle.checked = !desired;
            if (window.Swal) Swal.fire({ icon: 'error', title: 'Update Failed', text: 'Unable to update the bank status. Please try again.' });
        } finally { toggle.disabled = false; }
    });
});
</script>
@endpush
