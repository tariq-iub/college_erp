@extends('layouts.app')
@section('title', 'Scholarships')
@section('page-title', 'Scholarships')

@section('content')
<div class="content">
    <x-page-header title="Scholarships" subtitle="Award scholarships to students. They reduce the fee once posted against a semester bill.">
        <x-slot:actions><a href="{{ route('scholarships.awards.create') }}" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Award Scholarship</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <x-directory-table title="Scholarship Directory" :records="$awards" record-label="scholarship" class="mb-4">
        <x-slot:tools><x-directory-search :action="route('scholarships.awards.index')" placeholder="Name or roll number"><label for="status" class="visually-hidden">Status</label><select id="status" name="status" class="form-select w-auto"><option value="">All Statuses</option>@foreach (['active' => 'Active', 'stopped' => 'Stopped'] as $value => $label)<option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>@endforeach</select></x-directory-search></x-slot:tools>
        <thead><tr><th scope="col">Student</th><th scope="col">Scholarship</th><th scope="col">Value</th><th scope="col">Posted</th><th scope="col">Status</th><th scope="col" class="text-end">Created</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($awards as $award)
            @php($person = $people[$award->registration_id] ?? null)
            <tr>
                <td><span class="fw-bold">{{ $person?->name ?? '—' }}</span><span class="d-block small text-muted">{{ $person?->roll }} · {{ $person?->program }}</span></td>
                <td>{{ $award->type->name }}<span class="d-block small text-muted">{{ $award->semesters() }}</span></td><td>{{ $award->type::label($award->kind, $award->value) }}</td><td>{{ format_currency($award->posted ?? 0) }}</td>
                <td><x-status-badge :active="$award->status === 'active'" :label="Str::title($award->status)" /></td>
                <td class="text-end text-nowrap">{{ format_date($award->created_at) }}<span class="d-block small text-muted">{{ format_time($award->created_at) }}</span></td>
                <td class="text-end"><div class="action-group"><a href="{{ route('scholarships.awards.show', $award) }}" class="action-btn" title="Open Scholarship" aria-label="Open Scholarship"><i class="ti ti-eye" aria-hidden="true"></i></a></div></td>
            </tr>
        @empty
            <x-directory-empty columns="7" title="No Scholarships Found" icon="ti-award-off" />
        @endforelse
        </tbody>
    </x-directory-table>
    @if ($errors->type->any())<div class="alert alert-danger">{{ $errors->type->first() }}</div>@endif
    <x-directory-table title="Scholarship Types" description="A change applies to new awards only." :records="$types" record-label="type">
        <thead><tr><th scope="col">Name</th><th scope="col">Based On</th><th scope="col">Value</th><th scope="col">Active</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @foreach ([...$types, null] as $type)
            @php($form = 'type-'.($type?->id ?? 'new'))
            <tr>
                <td><input form="{{ $form }}" name="name" maxlength="100" value="{{ $type?->name }}" class="form-control" placeholder="New Scholarship Type" aria-label="Name" required></td>
                <td><select form="{{ $form }}" name="kind" class="form-select" aria-label="Based On">@foreach (\Modules\Scholarships\Models\ScholarshipType::KINDS as $kind => $label)<option value="{{ $kind }}" @selected($type?->kind === $kind)>{{ $label }}</option>@endforeach</select></td>
                <td><input form="{{ $form }}" type="number" name="value" min="1" step="1" value="{{ $type?->value }}" class="form-control" aria-label="Value" required></td>
                <td><input form="{{ $form }}" type="checkbox" name="is_active" value="1" class="form-check-input" @checked($type?->is_active ?? true) aria-label="Active"></td>
                <td class="text-end"><form method="POST" id="{{ $form }}" action="{{ $type ? route('scholarships.awards.types.update', $type) : route('scholarships.awards.types.store') }}">@csrf @if ($type) @method('PUT') @endif<button type="submit" class="btn btn-sm btn-outline-primary">{{ $type ? 'Save' : 'Add' }}</button></form></td>
            </tr>
        @endforeach
        </tbody>
    </x-directory-table>
</div>
@endsection
