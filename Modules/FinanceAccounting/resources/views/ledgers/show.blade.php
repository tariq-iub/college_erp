@extends('layouts.app')
@section('title', 'Student Ledger')
@section('page-title', 'Student Ledger')
@section('content')
@php($student = $registration->student)
@php($studentName = trim(($student?->first_name ?? '').' '.($student?->last_name ?? '')) ?: 'Student')
<div class="content">
    <x-page-header title="Student Ledger"><x-slot:actions><a href="{{ route('finance.ledgers.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Ledgers</a></x-slot:actions></x-page-header>
    @include('partials.alerts')
    <div class="row g-3 mb-4">
        <div class="col-xl-8"><div class="card h-100 mb-0"><div class="card-header"><h2 class="fs-17 mb-0">Student Profile</h2></div><div class="card-body"><div class="d-flex flex-wrap justify-content-between align-items-center gap-4">
            <div class="d-flex flex-wrap align-items-center gap-3">
                @if($student?->getFirstMediaUrl())<img src="{{ $student->getFirstMediaUrl() }}" alt="" class="rounded" style="width:100px;height:120px;object-fit:cover;">@else<span class="bg-light rounded d-inline-flex align-items-center justify-content-center text-secondary" style="width:100px;height:120px;"><i class="ti ti-user fs-1" aria-hidden="true"></i></span>@endif
                <div><h3 class="fs-20 fw-bold mb-2">{{ $studentName }}</h3><div class="text-secondary mb-1"><span class="fw-semibold">Father:</span> {{ $student?->father_name ?: '—' }}</div><div class="text-secondary mb-1"><span class="fw-semibold">CNIC:</span> {{ $student?->cnic ?: '—' }}</div><div class="text-secondary mb-1"><span class="fw-semibold">Program:</span> {{ $registration->sessionProgram?->program?->title ?: '—' }}</div><div class="text-secondary"><span class="fw-semibold">Academic Year:</span> {{ $registration->sessionProgram?->academicSession?->name ?: '—' }}</div></div>
            </div>
            <div class="d-grid gap-2"><button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#charge-modal"><i class="ti ti-plus me-1" aria-hidden="true"></i>Add Fee Charge</button><button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#discount-modal"><i class="ti ti-discount me-1" aria-hidden="true"></i>Apply Discount</button><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#challan-modal" @disabled($challanable->remaining < 1)><i class="ti ti-file-plus me-1" aria-hidden="true"></i>Generate Challan</button>@if($balance > 0 && $challanable->remaining < 1)<div class="small text-secondary">Unpaid challans cover the full balance.</div>@endif</div>
        </div></div></div></div>
        <div class="col-xl-4"><div class="card h-100 mb-0"><div class="card-header"><h2 class="fs-17 mb-0">Financial Summary</h2></div><div class="card-body p-0"><ul class="list-group list-group-flush">
            @foreach([['Total Billed', $debit, 'ti-receipt'], ['Total Paid & Discounts', $credit, 'ti-discount-check'], ['Net Pending Balance', $balance, 'ti-wallet']] as [$title, $amount, $icon])
                <li class="list-group-item d-flex align-items-center justify-content-between gap-3 py-3"><div class="d-flex align-items-center gap-2"><i class="ti {{ $icon }} fs-20 {{ $title === 'Net Pending Balance' ? ($balance === 0 ? 'text-success' : 'text-danger') : 'text-primary' }}" aria-hidden="true"></i><span>{{ $title }}</span></div><div class="text-end fw-bold {{ $title === 'Net Pending Balance' ? ($balance === 0 ? 'text-success' : 'text-danger') : '' }}">{{ format_currency($amount) }}@if($title === 'Net Pending Balance' && $balance === 0)<div class="small">Cleared</div>@endif</div></li>
            @endforeach
        </ul></div></div></div>
    </div>
    @if ($semesterBalances)
        <x-directory-table title="Balance by Semester" description="Payments and discounts settle the oldest semester first." class="mb-4">
            <thead><tr><th scope="col">Semester</th><th scope="col" class="text-end">Charged</th><th scope="col" class="text-end">Settled</th><th scope="col" class="text-end">Outstanding</th></tr></thead>
            <tbody>@foreach ($semesterBalances as $number => $item)<tr><td>{{ $number ? 'Semester '.$number : 'Not Linked to a Semester' }}</td><td class="text-end">{{ format_currency($item->charged) }}</td><td class="text-end">{{ format_currency($item->charged - $item->outstanding) }}</td><td class="text-end fw-semibold {{ $item->outstanding ? 'text-danger' : '' }}">{{ format_currency($item->outstanding) }}</td></tr>@endforeach</tbody>
        </x-directory-table>
    @endif
    <x-directory-table title="Ledger Statement" :records="$statement" record-label="entry" count-position="header-right">
        <thead><tr><th scope="col">Date</th><th scope="col">Entry #</th><th scope="col">Narration</th><th scope="col" class="text-end">Debit</th><th scope="col" class="text-end">Credit</th><th scope="col" class="text-end">Running Balance</th></tr></thead>
        <tbody>@php($running = $opening) @forelse($statement as $line)@php($running += $line->debit - $line->credit)<tr><td>{{ $line->entry->entry_date->format(setting('date_format', 'd-m-Y')) }}</td><td>{{ $line->entry->entry_number }}</td><td>{{ $line->entry->narration }}@if($line->entry->semester_number)<span class="d-block small text-muted">Semester {{ $line->entry->semester_number }}</span>@endif</td><td class="text-end">{{ $line->debit ? format_currency($line->debit) : '—' }}</td><td class="text-end">{{ $line->credit ? format_currency($line->credit) : '—' }}</td><td class="text-end fw-semibold">{{ format_currency($running) }}</td></tr>@empty<x-directory-empty columns="6" title="No Journal Entries Found" icon="ti-book-off" />@endforelse</tbody>
    </x-directory-table>
    <x-directory-table title="Challans" :records="$challans" record-label="challan" count-position="header-right" class="mt-4">
        <thead><tr><th scope="col">Challan Number</th><th scope="col">Issue Date</th><th scope="col">Due Date</th><th scope="col" class="text-end">Amount</th><th scope="col">Status</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>@forelse($challans as $challan)<tr><td>{{ $challan->challan_no }}@if($challan->semester_number)<span class="d-block small text-muted">Semester {{ $challan->semester_number }}</span>@endif</td><td>{{ $challan->issue_date->format(setting('date_format', 'd-m-Y')) }}</td><td>{{ $challan->due_date->format(setting('date_format', 'd-m-Y')) }}</td><td class="text-end">{{ format_currency($challan->ledger_amount) }}@if($challan->fine_amount > 0)<span class="d-block small text-muted">+ {{ format_currency((int) $challan->fine_amount) }} fine</span>@endif</td><td>@include('financeaccounting::challans.partials.status', ['status' => $challan->status])</td><td><div class="action-group"><a href="{{ route('challans.print', $challan) }}" target="_blank" rel="noopener" class="action-btn" title="Print Challan" aria-label="Print Challan"><i class="ti ti-printer" aria-hidden="true"></i></a><a href="{{ route('challans.download-pdf', $challan) }}" class="action-btn" title="Download PDF" aria-label="Download PDF"><i class="ti ti-download" aria-hidden="true"></i></a>@if($challan->status === 'unpaid')<a href="{{ route('finance.ledgers.challans.payment', [$registration, $challan]) }}" class="action-btn action-success" title="Record Payment" aria-label="Record Payment"><i class="ti ti-cash" aria-hidden="true"></i></a><form method="POST" action="{{ route('finance.ledgers.challans.cancel', [$registration, $challan]) }}" data-confirm-delete="Cancel this unpaid challan?" data-confirm-title="Cancel Challan" data-confirm-button="Cancel Challan">@csrf<button type="submit" class="action-btn action-danger" title="Cancel Challan" aria-label="Cancel Challan"><i class="ti ti-circle-x" aria-hidden="true"></i></button></form>@endif</div></td></tr>@empty<x-directory-empty columns="6" title="No Challans Found" icon="ti-file-off" />@endforelse</tbody>
    </x-directory-table>
</div>
<div class="modal fade" id="charge-modal" tabindex="-1" aria-labelledby="charge-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-lg"><div class="modal-content">
        <div class="modal-header"><h2 id="charge-modal-title" class="modal-title fs-18">Add Fee Charge</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body">
            <ul class="nav nav-tabs mb-4" role="tablist">
                <li class="nav-item" role="presentation"><button class="nav-link active" id="template-charge-tab" data-bs-toggle="tab" data-bs-target="#template-charge-pane" type="button" role="tab" aria-controls="template-charge-pane" aria-selected="true">Program Fee Template</button></li>
                <li class="nav-item" role="presentation"><button class="nav-link" id="custom-charge-tab" data-bs-toggle="tab" data-bs-target="#custom-charge-pane" type="button" role="tab" aria-controls="custom-charge-pane" aria-selected="false">Custom Fee Charge</button></li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane fade show active" id="template-charge-pane" role="tabpanel" aria-labelledby="template-charge-tab" tabindex="0">
                    <form id="template-charge-form" method="POST" action="{{ route('finance.ledgers.charges.template', $registration) }}">@csrf
                        <input type="hidden" name="template_fingerprint" value="{{ $templateFingerprint }}">
                        <div class="mb-3"><label class="form-label" for="template-charge-date">Date</label><input id="template-charge-date" name="entry_date" type="date" value="{{ old('entry_date', now()->toDateString()) }}" class="form-control" required></div>
                        <div class="mb-3"><label class="form-label" for="template-charge-semester">Semester</label><select id="template-charge-semester" name="semester_number" class="form-select"><option value="">Not Linked to a Semester</option>@for ($number = 1; $number <= $semesterCount; $number++)<option value="{{ $number }}" @selected((int) old('semester_number', $currentSemester) === $number)>Semester {{ $number }}</option>@endfor</select></div>
                        @if (! $feeTemplate || $feeTemplate->heads->isEmpty())
                            <div class="alert alert-info mb-0" role="status">No fee template with fee heads is assigned to this program. Use the Custom Fee Charge tab.</div>
                        @else
                            <p class="text-secondary mb-3">{{ $feeTemplate->title }}</p>
                            @unless ($templateCanPost)<div class="alert alert-warning" role="status">Each fee head must have a name and a positive whole amount before this template can be posted.</div>@endunless
                            <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th scope="col">Fee Head</th><th scope="col" class="text-end">Amount</th></tr></thead><tbody>
                                @foreach ($feeTemplate->heads as $head)<tr><td>{{ $head->feeHead?->title ?: '—' }}</td><td class="text-end">{{ $templateCanPost ? format_currency((int) $head->amount) : format_currency((float) $head->amount) }}</td></tr>@endforeach
                            </tbody><tfoot><tr><th scope="row">Total Amount</th><th class="text-end">{{ $templateCanPost ? format_currency($feeTemplate->heads->sum(fn ($head) => (int) $head->amount)) : format_currency($feeTemplate->heads->sum('amount')) }}</th></tr></tfoot></table></div>
                            @if ($templateCanPost && $postedTemplateCharges > 0)
                                <div class="alert alert-warning mt-3 mb-0">
                                    <p class="mb-2">This ledger already has {{ $postedTemplateCharges }} {{ Str::plural('charge', $postedTemplateCharges) }} for these fee heads. Adding them again increases the student's balance.</p>
                                    <div class="form-check mb-0">
                                        <input type="checkbox" class="form-check-input" id="template-confirm-repeat" name="confirm_repeat" value="{{ $postedTemplateCharges }}" required>
                                        <label class="form-check-label" for="template-confirm-repeat">I have reviewed the ledger and want to charge these fees again.</label>
                                    </div>
                                </div>
                            @endif
                        @endif
                    </form>
                </div>
                <div class="tab-pane fade" id="custom-charge-pane" role="tabpanel" aria-labelledby="custom-charge-tab" tabindex="0">
                    <form id="custom-charge-form" method="POST" action="{{ route('finance.ledgers.charges.store', $registration) }}">@csrf
                        <div class="mb-3"><label class="form-label" for="custom-charge-date">Date</label><input id="custom-charge-date" name="entry_date" type="date" value="{{ old('entry_date', now()->toDateString()) }}" class="form-control" required></div>
                        <div class="mb-3"><label class="form-label" for="custom-charge-semester">Semester</label><select id="custom-charge-semester" name="semester_number" class="form-select"><option value="">Not Linked to a Semester</option>@for ($number = 1; $number <= $semesterCount; $number++)<option value="{{ $number }}" @selected((int) old('semester_number', $currentSemester) === $number)>Semester {{ $number }}</option>@endfor</select></div>
                        <div class="mb-3"><label class="form-label" for="custom-charge-amount">Amount</label><input id="custom-charge-amount" name="amount" type="number" min="1" step="1" max="9999999999" value="{{ old('amount') }}" class="form-control" required></div>
                        <div><label class="form-label" for="custom-charge-narration">Narration</label><input id="custom-charge-narration" name="narration" type="text" maxlength="255" value="{{ old('narration') }}" class="form-control" required></div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal-footer d-flex justify-content-end gap-2"><button id="charge-submit" type="submit" class="btn btn-primary" form="template-charge-form" @disabled(! $templateCanPost)>Add Fee Charge</button><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button></div>
    </div></div>
</div>
@foreach([['discount-modal', 'Apply Discount', route('finance.ledgers.discounts.store', $registration), 'entry_date'], ['challan-modal', 'Generate Challan', route('finance.ledgers.challans.store', $registration), 'due_date']] as [$modalId, $heading, $action, $dateField])
<div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-labelledby="{{ $modalId }}-title" aria-hidden="true"><div class="modal-dialog modal-lg"><form class="modal-content" method="POST" action="{{ $action }}">@csrf<div class="modal-header"><h2 id="{{ $modalId }}-title" class="modal-title fs-18">{{ $heading }}</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div><div class="modal-body">
<div class="mb-3"><label class="form-label" for="{{ $modalId }}-date">{{ $dateField === 'due_date' ? 'Due Date' : 'Date' }}</label><input id="{{ $modalId }}-date" name="{{ $dateField }}" type="date" value="{{ $dateField === 'due_date' ? old('due_date', now()->addDays(7)->toDateString()) : now()->toDateString() }}" class="form-control" required></div>
<div class="mb-3"><label class="form-label" for="{{ $modalId }}-amount">Amount</label><input id="{{ $modalId }}-amount" name="amount" type="number" min="1" step="1" max="{{ $dateField === 'due_date' ? min($challanable->remaining, 9999999999) : 9999999999 }}" value="{{ $dateField === 'due_date' ? $challanable->remaining : '' }}" class="form-control" @if($dateField === 'due_date' && $challanable->on_challans) aria-describedby="challan-amount-help" @endif required>@if($dateField === 'due_date' && $challanable->on_challans)<div id="challan-amount-help" class="form-text">Pending balance {{ format_currency($balance) }}, less {{ format_currency($challanable->on_challans) }} already on unpaid challans.</div>@endif</div>
<div><label class="form-label" for="{{ $modalId }}-narration">Narration</label><input id="{{ $modalId }}-narration" name="narration" type="text" maxlength="255" class="form-control" required></div></div><div class="modal-footer d-flex justify-content-end gap-2"><button type="submit" class="btn btn-primary">{{ $heading }}</button><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button></div></form></div></div>
@endforeach
@endsection

@push('scripts')
<script>
    document.querySelectorAll('#charge-modal [data-bs-toggle="tab"]').forEach(function (tab) {
        tab.addEventListener('shown.bs.tab', function (event) {
            const manual = event.target.id === 'custom-charge-tab';
            const submit = document.getElementById('charge-submit');
            submit.setAttribute('form', manual ? 'custom-charge-form' : 'template-charge-form');
            submit.disabled = !manual && @json(! $templateCanPost);
        });
    });
</script>
@endpush
