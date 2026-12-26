@extends('layouts.app')
@section('title', 'Manage Clearance')
@section('page-title', 'Fee Clearance')

@section('content')
<div class="content">
    <x-page-header :title="$student?->name ?? 'Student'" :subtitle="$registration->college_roll_number">
        <x-slot:actions>
            @if (auth()->user()->canAccessRoute('finance.ledgers.show'))<a href="{{ route('finance.ledgers.show', $registration) }}" class="btn btn-outline-primary">Open Student Ledger</a>@endif
            <a href="{{ route('finance.clearance.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Fee Clearance</a>
        </x-slot:actions>
    </x-page-header>
    @include('partials.alerts')

    <div class="row g-4 mb-4">
        <div class="col-lg-5">
            <section class="card h-100 mb-0">
                <div class="card-header d-flex justify-content-between align-items-center gap-2"><h2 class="fs-17 mb-0">Clearance Status</h2><x-status-badge :active="$check->blocked ? false : ($check->arrears && ! $check->overridden ? null : true)" :label="$check->arrears === 0 ? 'Cleared' : ($check->overridden ? 'Override' : ($check->blocked ? 'Blocked' : 'Warning'))" /></div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between"><span>Total Balance</span><span class="fw-semibold">{{ format_currency($check->balance) }}</span></li>
                    <li class="list-group-item d-flex justify-content-between"><span>Unpaid Fees Now Due</span><span class="fw-semibold">{{ format_currency($check->arrears) }}</span></li>
                    <li class="list-group-item d-flex justify-content-between"><span>Policy</span><span class="fw-semibold">{{ \Modules\FinanceAccounting\Services\FeeClearanceService::ACTIONS[$policy] }}</span></li>
                </ul>
            </section>
        </div>
        <div class="col-lg-7">
            <form method="POST" action="{{ route('finance.clearance.grant', $registration->id) }}" class="card h-100 mb-0">
                @csrf
                <div class="card-header"><h2 class="fs-17 mb-0">Grant Override</h2></div>
                <div class="card-body">
                    <p class="text-muted">The student passes the clearance check until this date. The balance does not change.</p>
                    <div class="mb-3">
                        <label class="form-label" for="valid_until">Valid Until <span class="text-danger">*</span></label>
                        <input type="date" id="valid_until" name="valid_until" min="{{ today()->toDateString() }}" value="{{ old('valid_until', today()->addDays(30)->toDateString()) }}" class="form-control @error('valid_until') is-invalid @enderror" required>
                        @error('valid_until')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <label class="form-label" for="reason">Reason <span class="text-danger">*</span></label>
                    <textarea id="reason" name="reason" rows="2" maxlength="1000" class="form-control @error('reason') is-invalid @enderror" required>{{ old('reason') }}</textarea>
                    @error('reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="card-footer text-end"><button type="submit" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Grant Override</button></div>
            </form>
        </div>
    </div>

    <x-directory-table title="Override History" :records="$overrides" record-label="override">
        <thead><tr><th scope="col">Reason</th><th scope="col">Valid Until</th><th scope="col">Granted By</th><th scope="col">Status</th><th scope="col" class="text-end">Created</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($overrides as $override)
            <tr>
                <td>{{ $override->reason }}</td><td>{{ format_date($override->valid_until) }}</td><td>{{ $override->creator?->name ?? '—' }}</td>
                <td><x-status-badge :active="$override->isValid()" :label="$override->revoked_at ? 'Revoked' : ($override->isValid() ? 'Valid' : 'Expired')" /></td>
                <td class="text-end text-nowrap">{{ format_date($override->created_at) }}<span class="d-block small text-muted">{{ format_time($override->created_at) }}</span></td>
                <td class="text-end"><div class="action-group">@if ($override->isValid())<form method="POST" action="{{ route('finance.clearance.revoke', [$registration->id, $override->id]) }}" data-confirm-delete="The student will no longer pass the clearance check because of this override." data-confirm-title="Revoke Override?" data-confirm-button="Revoke">@csrf @method('DELETE')<button type="submit" class="action-btn action-danger" title="Revoke Override" aria-label="Revoke Override"><i class="ti ti-x" aria-hidden="true"></i></button></form>@endif</div></td>
            </tr>
        @empty
            <x-directory-empty columns="6" title="No Overrides Granted" icon="ti-shield-off" />
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection
