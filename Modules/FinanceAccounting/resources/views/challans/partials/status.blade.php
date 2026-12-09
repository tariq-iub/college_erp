@if ($status === 'unpaid')
    <span class="status-badge bg-warning-subtle text-warning-emphasis"><i class="ti ti-clock" aria-hidden="true"></i>Unpaid</span>
@else
    <x-status-badge :active="$status === 'paid' ? true : ($status === 'cancelled' ? false : null)" :label="ucfirst($status)" />
@endif
