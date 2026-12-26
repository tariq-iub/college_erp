@extends('layouts.app')
@section('title', 'Grade Schemes')
@section('page-title', 'Grade Schemes')

@section('content')
<div class="content">
    <x-page-header title="Grade Schemes" subtitle="How each university turns marks into grades, and when a student passes.">
        <x-slot:actions><a href="{{ route('examinations.schemes.create') }}" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Add Grade Scheme</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <x-directory-table title="Grade Scheme Directory" :records="$schemes" record-label="scheme">
        <thead><tr><th scope="col">Name</th><th scope="col">Grades</th><th scope="col">Exams</th><th scope="col">Repeated Courses</th><th scope="col" class="text-end">Created</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($schemes as $scheme)
            <tr>
                <td class="fw-bold">{{ $scheme->name }}</td><td>{{ $scheme->bands_count }}</td><td>{{ $scheme->exams_count }}</td><td>{{ $scheme::REPEAT_RULES[$scheme->repeat_rule] }}</td>
                <td class="text-end text-nowrap">{{ format_date($scheme->created_at) }}<span class="d-block small text-muted">{{ format_time($scheme->created_at) }}</span></td>
                <td class="text-end"><div class="action-group">
                    <a href="{{ route('examinations.schemes.edit', $scheme) }}" class="action-btn" title="Edit Grade Scheme" aria-label="Edit Grade Scheme"><i class="ti ti-edit" aria-hidden="true"></i></a>
                    <a href="{{ route('examinations.schemes.create', ['copy' => $scheme->id]) }}" class="action-btn" title="Copy Grade Scheme" aria-label="Copy Grade Scheme"><i class="ti ti-copy" aria-hidden="true"></i></a>
                    @unless ($scheme->exams_count)<form method="POST" action="{{ route('examinations.schemes.destroy', $scheme) }}" data-confirm-delete="Delete this grade scheme? This cannot be undone." data-confirm-title="Delete Grade Scheme?" data-confirm-button="Delete Grade Scheme">@csrf @method('DELETE')<button type="submit" class="action-btn action-danger" title="Delete Grade Scheme" aria-label="Delete Grade Scheme"><i class="ti ti-trash" aria-hidden="true"></i></button></form>@endunless
                </div></td>
            </tr>
        @empty
            <x-directory-empty columns="6" title="No Grade Schemes Yet" icon="ti-award-off">Add the grading rules of your university before creating an exam.</x-directory-empty>
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection
