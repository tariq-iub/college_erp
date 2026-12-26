@extends('layouts.app')
@php($title = $record->exists ? 'Edit Affiliation Record' : 'Add Affiliation Record')
@section('title', $title)
@section('page-title', $title)

@section('content')
<div class="content">
    <x-page-header :title="$title" :subtitle="collect([$sessionProgram->program?->title, $sessionProgram->academicSession?->name, $sessionProgram->university?->name])->filter()->join(' · ')">
        <x-slot:actions>
            <a href="{{ route('session-programs.show', $sessionProgram) }}" class="btn btn-outline-secondary">Back to Session Program</a>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    <form method="POST" enctype="multipart/form-data" class="card"
          action="{{ $record->exists ? route('session-programs.affiliations.update', [$sessionProgram, $record->id]) : route('session-programs.affiliations.store', $sessionProgram) }}">
        @csrf
        @if ($record->exists) @method('PUT') @endif
        <div class="card-header"><h2 class="fs-17 mb-0">Affiliation Details</h2></div>
        <div class="card-body">
            <div class="row g-3">
                @foreach (['type' => ['Record Type', $record::TYPES], 'status' => ['Status', $record::STATUSES]] as $field => [$label, $options])
                    <div class="col-md-4">
                        <label class="form-label" for="{{ $field }}">{{ $label }} <span class="text-danger">*</span></label>
                        <select id="{{ $field }}" name="{{ $field }}" class="form-select @error($field) is-invalid @enderror" required>
                            @foreach ($options as $value => $text)
                                <option value="{{ $value }}" @selected(old($field, $record->$field) === $value)>{{ $text }}</option>
                            @endforeach
                        </select>
                        @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                @endforeach
                <div class="col-md-4">
                    <label class="form-label" for="reference_number">Reference Number</label>
                    <input id="reference_number" name="reference_number" maxlength="100" class="form-control @error('reference_number') is-invalid @enderror" value="{{ old('reference_number', $record->reference_number) }}">
                    @error('reference_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                @foreach (['valid_from' => ['Valid From', 'Required once the affiliation is approved.'], 'valid_until' => ['Valid Until', 'Leave blank if the approval has no end date.'], 'renewal_due_on' => ['Renewal Due On', 'If blank, renewal is due '.$record::RENEWAL_NOTICE_DAYS.' days before the end date.']] as $field => [$label, $help])
                    <div class="col-md-4">
                        <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                        <input type="date" id="{{ $field }}" name="{{ $field }}" class="form-control @error($field) is-invalid @enderror" value="{{ old($field, $record->$field?->format('Y-m-d')) }}" aria-describedby="{{ $field }}-help">
                        @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div id="{{ $field }}-help" class="form-text">{{ $help }}</div>
                    </div>
                @endforeach
                <div class="col-md-4">
                    <label class="form-label" for="approved_seats">Approved Seats</label>
                    <input type="number" id="approved_seats" name="approved_seats" min="1" max="100000" class="form-control @error('approved_seats') is-invalid @enderror" value="{{ old('approved_seats', $record->approved_seats) }}" aria-describedby="approved-seats-help">
                    @error('approved_seats')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div id="approved-seats-help" class="form-text">Kept for reference. The program's Allowed Seats ({{ $sessionProgram->allowed_seats ?: 'not set' }}) controls registration.</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="fee_paid">Fee Paid</label>
                    <input type="number" id="fee_paid" name="fee_paid" min="0" step="0.01" class="form-control @error('fee_paid') is-invalid @enderror" value="{{ old('fee_paid', $record->fee_paid) }}" aria-describedby="fee-paid-help">
                    @error('fee_paid')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div id="fee-paid-help" class="form-text">Kept for reference. It is not posted to the accounts.</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="letter">Letter File</label>
                    <input type="file" id="letter" name="letter" accept="image/jpeg,image/png,image/webp,application/pdf" class="form-control @error('letter') is-invalid @enderror" aria-describedby="letter-help">
                    @error('letter')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div id="letter-help" class="form-text">JPG, PNG, WebP or PDF, up to 10 MB. Letters already added are kept.</div>
                </div>
                <div class="col-12">
                    <label class="form-label" for="remarks">Conditions / Remarks</label>
                    <textarea id="remarks" name="remarks" rows="3" maxlength="5000" class="form-control @error('remarks') is-invalid @enderror">{{ old('remarks', $record->remarks) }}</textarea>
                    @error('remarks')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-between">
            <a href="{{ route('session-programs.show', $sessionProgram) }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy" aria-hidden="true"></i> Save Affiliation Record</button>
        </div>
    </form>
</div>
@endsection
