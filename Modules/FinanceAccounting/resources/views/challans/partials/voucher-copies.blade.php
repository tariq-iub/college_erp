@php
    $student = $challan->enrollment?->student;
    $studentName = trim(($student?->first_name ?? '').' '.($student?->last_name ?? '')) ?: '—';
    $program = $challan->enrollment?->sessionProgram?->program?->title ?: '—';
    $rollNumber = $challan->enrollment?->college_roll_number ?: '—';
    $compact = $challan->items->count() >= 6 || mb_strlen($studentName) > 35 || mb_strlen($program) > 45 || mb_strlen($challan->remarks ?? '') > 55 || mb_strlen($institution?->name ?? '') > 45;
@endphp
<div class="sheet {{ $compact ? 'compact' : '' }}">
<table class="copies" role="presentation"><tr>
@foreach (["Bank's Copy", "College's Copy", "Student's Copy"] as $copy)
    <td class="copy-cell {{ !$loop->last ? 'copy-divider' : '' }}"><div class="copy-content">
        @if (in_array($challan->status, ['paid', 'cancelled'], true))<div class="status-stamp {{ $challan->status }}"><span class="status-stamp-label">{{ strtoupper($challan->status) }}</span></div>@endif
        <div class="copy-title">{{ $copy }}</div>
        <table class="header" role="presentation"><colgroup><col style="width: 20%"><col style="width: 80%"></colgroup><tr>
            <td class="logo-cell" width="20%">@if($logo)<img class="logo" src="{{ $logo }}" width="{{ $logoWidth }}" height="{{ $logoHeight }}" alt="Institute Logo">@endif</td>
            <td class="institute" width="80%"><div class="institute-name">{{ setting('business_name') ?: ($institution?->name ?: 'Institute') }}</div>@if(setting('tagline'))<div class="institute-detail">{{ setting('tagline') }}</div>@endif @if(setting('address') ?: $institution?->address)<div class="institute-detail">{{ setting('address') ?: $institution?->address }}</div>@endif @if((setting('contact_phone') ?: $institution?->phone) || (setting('contact_email') ?: $institution?->email))<div class="institute-detail">{{ setting('contact_phone') ?: $institution?->phone }} @if(setting('contact_email') ?: $institution?->email) {{ setting('contact_email') ?: $institution?->email }} @endif</div>@endif</td>
        </tr></table>
        <table class="bank"><tr><td class="bank-heading">Bank &amp; Collection Account</td></tr><tr><td>Bank: <strong>{{ $bank?->bank_name ?: '—' }}</strong> &nbsp; Account No.: <strong>{{ $bank?->account_number ?: '—' }}</strong></td></tr></table>
        <table class="details"><tbody>
            <tr><td class="label">Voucher No.</td><td class="value">{{ $challan->challan_no }}</td></tr>
            <tr><td>Print Date</td><td>{{ $printedAt->format(setting('date_format', 'd-m-Y')) }}</td></tr>
            <tr><td>Due Date</td><td><strong>{{ $challan->due_date?->format(setting('date_format', 'd-m-Y')) ?: '—' }}</strong></td></tr>
            <tr><td>Student's Name</td><td>{{ $studentName }}</td></tr>
            <tr><td>CNIC No.</td><td>{{ $student?->cnic ?: '—' }}</td></tr>
            <tr><td>Father's Name</td><td>{{ $student?->father_name ?: '—' }}</td></tr>
            <tr><td>Student ID</td><td>{{ $rollNumber }}</td></tr>
            <tr><td>Degree / Course</td><td><strong>{{ $program }}</strong></td></tr>
            <tr><td>Class / Semester</td><td>—</td></tr>
            <tr><td>On Account of</td><td>Fee Payment</td></tr>
            <tr><td>Comments</td><td>{{ $challan->remarks ?: '—' }}</td></tr>
        </tbody></table>
        <table class="fees"><thead><tr><th>Fee Breakdown</th><th class="amount">Amount</th></tr></thead><tbody>
            @forelse($challan->items as $item)<tr><td>{{ $item->description }}</td><td class="amount">{{ format_currency((float) $item->amount) }}</td></tr>@empty<tr><td>—</td><td class="amount">—</td></tr>@endforelse
            @if((float) $challan->fine_amount > 0)<tr><td>Fine / Arrears</td><td class="amount">{{ format_currency((float) $challan->fine_amount) }}</td></tr>@endif
            <tr class="total"><th>Total Amount</th><th class="amount">{{ format_currency((float) $challan->total_amount) }}</th></tr>
        </tbody></table>
        @if(!$isPdf || $includeFine)
        <div class="fine-block" @if(!$includeFine) style="display:none" @endif>
            <table class="fine-table"><thead><tr><th colspan="2">Late Payment Fine</th></tr></thead><tbody>
                <tr><td>Up to 10th of the month</td><td class="amount">{{ format_currency(0) }}</td></tr>
                <tr><td>11th to 15th</td><td class="amount">{{ format_currency(500) }}</td></tr>
                <tr><td>16th to 20th &amp; onward</td><td class="amount">{{ format_currency(1000) }}</td></tr>
            </tbody></table>
        </div>
        @endif
        <div class="words">In words:<div class="words-line"></div><div class="words-line"></div></div>
        <table class="signatures"><tr><td><div class="signature-line">Depositor's Signature</div></td><td><div class="signature-line">Bankers Stamp &amp; Signature</div></td></tr></table>
        <div class="note">Note: Fee once deposited is non Refundable/Non Transferable (CEO)</div>
    </div></td>
@endforeach
</tr></table>
</div>
