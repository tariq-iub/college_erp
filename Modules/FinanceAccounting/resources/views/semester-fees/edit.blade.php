@extends('layouts.app')
@section('title', 'Edit Semester Fees')
@section('page-title', 'Semester Fees')

@section('content')
<div class="content">
    <x-page-header :title="$offering->program" :subtitle="collect([$offering->session, $offering->university])->filter()->join(' · ')">
        <x-slot:actions><a href="{{ route('finance.semester-fees.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Semester Fees</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')

    <form method="POST" action="{{ route('finance.semester-fees.copy', $offering->id) }}" class="card mb-4" data-confirm-delete="The fees below will be replaced for every semester." data-confirm-title="Replace Semester Fees?" data-confirm-button="Replace Fees">
        @csrf
        <div class="card-header"><h2 class="fs-17 mb-0">Copy Fees</h2></div>
        <div class="card-body">
            <label class="form-label" for="source_id">Copy From</label>
            <select id="source_id" name="source_id" class="form-select" required>
                @if ($offering->fee_template_id)<option value="0">Program Fee Template, in Every Semester</option>@endif
                @foreach ($sources as $source)<option value="{{ $source->id }}">{{ collect([$source->program, $source->session, $source->university])->filter()->join(' — ') }}</option>@endforeach
            </select>
            @if (! $offering->fee_template_id && $sources->isEmpty())<div class="form-text">This program has no fee template, and no other program has semester fees yet.</div>@endif
        </div>
        <div class="card-footer text-end"><button type="submit" class="btn btn-outline-primary" @disabled(! $offering->fee_template_id && $sources->isEmpty())><i class="ti ti-copy me-2" aria-hidden="true"></i>Copy Fees</button></div>
    </form>

    <form method="POST" action="{{ route('finance.semester-fees.update', $offering->id) }}" class="card" id="fee-plan">
        @csrf @method('PUT')
        <div class="card-header"><h2 class="fs-17 mb-1">Fees by Semester</h2><p class="small text-muted mb-0">Leave a box empty if the fee is not charged in that semester. Changes do not affect students who are already billed.</p></div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table erp-directory-table mb-0 align-middle" aria-label="Fees by Semester">
                    <thead><tr><th scope="col">Fee Head</th>@for ($semester = 1; $semester <= $semesters; $semester++)<th scope="col">Semester {{ $semester }}</th>@endfor</tr></thead>
                    <tbody>
                    @forelse ($heads as $head)
                        <tr>
                            <td class="fw-bold text-nowrap">{{ $head->title }}@unless ($head->is_active)<span class="d-block small text-muted fw-normal">Inactive</span>@endunless</td>
                            @for ($semester = 1; $semester <= $semesters; $semester++)
                                <td><input type="number" name="fees[{{ $head->id }}][{{ $semester }}]" data-semester="{{ $semester }}" min="0" max="9999999999" step="1" value="{{ old("fees.{$head->id}.$semester", $amounts[$head->id][$semester] ?? '') }}" class="form-control @error("fees.{$head->id}.$semester") is-invalid @enderror" style="min-width: 100px" aria-label="{{ $head->title }}, Semester {{ $semester }}"></td>
                            @endfor
                        </tr>
                    @empty
                        <x-directory-empty :columns="$semesters + 1" title="No Active Fee Heads" icon="ti-tags-off">Add fee heads in Data Library first.</x-directory-empty>
                    @endforelse
                    </tbody>
                    <tfoot><tr><td class="fw-bold">Total</td>@for ($semester = 1; $semester <= $semesters; $semester++)<td class="fw-bold" data-total="{{ $semester }}"></td>@endfor</tr></tfoot>
                </table>
            </div>
        </div>
        <div class="card-footer text-end"><button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-2" aria-hidden="true"></i>Save Semester Fees</button></div>
    </form>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const form = document.getElementById('fee-plan');
    const refresh = () => form.querySelectorAll('[data-total]').forEach(cell => {
        const total = [...form.querySelectorAll(`[data-semester="${cell.dataset.total}"]`)].reduce((sum, input) => sum + (Number(input.value) || 0), 0);
        cell.textContent = total.toLocaleString('en-US');
    });
    form.addEventListener('input', refresh);
    refresh();
})();
</script>
@endpush
