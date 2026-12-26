@extends('layouts.app')
@section('title', 'Fee Clearance')
@section('page-title', 'Fee Clearance')

@section('content')
<div class="content">
    <x-page-header title="Fee Clearance" subtitle="Decide what happens when a student has unpaid fees, and make exceptions." />
    @include('partials.alerts')

    <form method="POST" action="{{ route('finance.clearance.policy') }}" class="card mb-4">
        @csrf @method('PUT')
        <div class="card-header"><h2 class="fs-17 mb-0">Clearance Policy</h2></div>
        <div class="card-body">
            @foreach (['warn' => ['Warn Only', 'Students with unpaid fees can be promoted. Staff are told how many have unpaid fees.'], 'block' => ['Block', 'Students with unpaid fees cannot be promoted until they pay or have an override.']] as $value => [$label, $help])
                <div class="form-check {{ $loop->first ? 'mb-3' : '' }}"><input type="radio" class="form-check-input" id="policy-{{ $value }}" name="action" value="{{ $value }}" @checked($policy === $value)><label class="form-check-label" for="policy-{{ $value }}"><strong class="text-body">{{ $label }}</strong><span class="d-block small text-muted">{{ $help }}</span></label></div>
            @endforeach
        </div>
        <div class="card-footer text-end"><button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-2" aria-hidden="true"></i>Save Policy</button></div>
    </form>

    <x-directory-table title="Students With Unpaid Fees" description="Unpaid challans that are not yet due are not counted." :records="$registrations" record-label="student">
        <x-slot:tools><x-directory-search :action="route('finance.clearance.index')" placeholder="Name or college roll number" /></x-slot:tools>
        <thead><tr><th scope="col">Student</th><th scope="col">Program</th><th scope="col">Semester</th><th scope="col" class="text-end">Unpaid Fees</th><th scope="col">Clearance</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($registrations as $registration)
            @php($check = $checks[$registration->id])
            @php($offering = $offerings->get($registration->session_program_id))
            <tr>
                <td><span class="fw-bold">{{ $names[$registration->student_id]->name ?? '—' }}</span><span class="d-block small text-muted">{{ $registration->college_roll_number ?: '—' }}</span></td>
                <td>{{ $offering?->program ?? '—' }}<span class="d-block small text-muted">{{ $offering?->session }}</span></td>
                <td>{{ isset($semesters[$registration->id]) ? 'Semester '.$semesters[$registration->id]->number : '—' }}</td>
                <td class="text-end">{{ format_currency($check->arrears) }}</td>
                <td><x-status-badge :active="$check->overridden ? true : ($check->blocked ? false : null)" :label="$check->overridden ? 'Override' : ($check->blocked ? 'Blocked' : 'Warning')" /></td>
                <td class="text-end"><div class="action-group"><a href="{{ route('finance.clearance.show', $registration->id) }}" class="action-btn" title="Manage Clearance" aria-label="Manage Clearance"><i class="ti ti-shield-check" aria-hidden="true"></i></a></div></td>
            </tr>
        @empty
            <x-directory-empty columns="6" title="No Students With Unpaid Fees" icon="ti-circle-check" />
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection
