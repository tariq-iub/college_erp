@extends('layouts.app')
@section('title', 'Semester Fees')
@section('page-title', 'Semester Fees')

@section('content')
<div class="content">
    <x-page-header title="Semester Fees" subtitle="Set the fee of each semester for every affiliated program." />
    @include('partials.alerts')

    <x-directory-table title="Fee Plan Directory" :records="$programs" record-label="program">
        <x-slot:tools><x-directory-search :action="route('finance.semester-fees.index')" placeholder="Program, session, or university" /></x-slot:tools>
        <thead><tr><th scope="col">Program</th><th scope="col">University</th><th scope="col">Semesters With Fees</th><th scope="col" class="text-end">Total Fee</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($programs as $program)
            <tr>
                <td><span class="fw-bold">{{ $program->program }}</span><span class="d-block small text-muted">{{ $program->session }}</span></td>
                <td>{{ $program->university ?? '—' }}</td>
                <td>@if ($total = $totals->get($program->id)){{ $total->semesters }}@else<x-status-badge label="Not Set" />@endif</td>
                <td class="text-end">{{ $total ? format_currency((int) $total->total) : '—' }}</td>
                <td class="text-end"><div class="action-group"><a href="{{ route('finance.semester-fees.edit', $program->id) }}" class="action-btn" title="Edit Semester Fees" aria-label="Edit Semester Fees"><i class="ti ti-edit" aria-hidden="true"></i></a></div></td>
            </tr>
        @empty
            <x-directory-empty columns="5" title="No Programs Found" icon="ti-list-search" />
        @endforelse
        </tbody>
    </x-directory-table>

    <form method="POST" action="{{ route('finance.semester-fees.fines') }}" class="card mt-4">
        @csrf @method('PUT')
        <div class="card-header"><h2 class="fs-17 mb-1">Late Fines</h2><p class="small text-muted mb-0">The fine is a fixed amount set by how late a challan is paid, and is charged when the payment is recorded. Leave all rows empty to charge no fines.</p></div>
        <div class="card-body">
            @for ($row = 0; $row < $fineRows; $row++)
                <div class="row g-3 {{ $row ? 'mt-0' : '' }}">
                    <div class="col-md-6">
                        <label class="form-label" for="days-{{ $row }}">Days After Due Date, From</label>
                        <input type="number" id="days-{{ $row }}" name="rules[{{ $row }}][days_late]" min="1" max="365" value="{{ old("rules.$row.days_late", $rules->get($row)?->days_late) }}" class="form-control @error("rules.$row.days_late") is-invalid @enderror">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="fine-{{ $row }}">Fine Amount</label>
                        <input type="number" id="fine-{{ $row }}" name="rules[{{ $row }}][amount]" min="1" max="9999999" step="1" value="{{ old("rules.$row.amount", $rules->get($row)?->amount) }}" class="form-control @error("rules.$row.amount") is-invalid @enderror">
                    </div>
                </div>
            @endfor
        </div>
        <div class="card-footer text-end"><button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-2" aria-hidden="true"></i>Save Late Fines</button></div>
    </form>
</div>
@endsection
