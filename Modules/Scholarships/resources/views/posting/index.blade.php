@extends('layouts.app')
@section('title', 'Post Scholarships')
@section('page-title', 'Post Scholarships')

@section('content')
<div class="content">
    <x-page-header title="Post Scholarships" subtitle="Post scholarships as fee discounts after billing a semester and before generating its challans." />
    @include('partials.alerts')
    <form method="POST" action="{{ route('scholarships.posting.store') }}" id="post-scholarships">@csrf</form>
    <x-directory-table title="Ready to Post" description="Billed semesters with an active scholarship." :records="$rows" record-label="scholarship">
        <thead><tr><th scope="col"><input type="checkbox" class="form-check-input" id="select-all" checked aria-label="Select All"></th><th scope="col">Student</th><th scope="col">Scholarship</th><th scope="col" class="text-end">Semester Bill</th><th scope="col" class="text-end">Amount</th></tr></thead>
        <tbody>
        @forelse ($rows as $row)
            <tr>
                <td><input form="post-scholarships" type="checkbox" class="form-check-input" data-row name="rows[{{ $row->award->id }}-{{ $row->semester }}]" value="{{ $row->amount }}" checked aria-label="Select {{ $row->person->name }}"></td>
                <td><span class="fw-bold">{{ $row->person->name }}</span><span class="d-block small text-muted">{{ $row->person->roll }} · {{ $row->person->program }}</span></td>
                <td>{{ $row->award->type->name }}<span class="d-block small text-muted">{{ $row->award->type::label($row->award->kind, $row->award->value) }}, Semester {{ $row->semester }}</span></td><td class="text-end">{{ format_currency($row->bill) }}</td><td class="text-end fw-bold">{{ format_currency($row->amount) }}</td>
            </tr>
        @empty
            <x-directory-empty columns="5" title="Nothing to Post" icon="ti-circle-check">Every billed semester with a scholarship is posted.</x-directory-empty>
        @endforelse
        </tbody>
    </x-directory-table>
    @if ($rows->isNotEmpty())<div class="d-flex justify-content-end align-items-center gap-3 mt-3">@if ($left)<span class="text-muted">{{ $left }} more after these.</span>@endif<button type="submit" form="post-scholarships" class="btn btn-primary">Post Selected</button></div>@endif
</div>
@endsection
@push('scripts')
<script>document.getElementById('select-all')?.addEventListener('change', event => document.querySelectorAll('[data-row]').forEach(box => box.checked = event.target.checked));</script>
@endpush
