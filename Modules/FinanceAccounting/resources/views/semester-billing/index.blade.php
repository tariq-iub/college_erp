@extends('layouts.app')
@section('title', 'Semester Billing')
@section('page-title', 'Semester Billing')

@section('content')
<div class="content">
    <x-page-header title="Semester Billing" subtitle="Charge semester fees and generate challans for a whole class." />
    @include('partials.alerts')

    <x-directory-table title="Program Directory" :records="$programs" record-label="program">
        <x-slot:tools><x-directory-search :action="route('finance.semester-billing.index')" placeholder="Program, session, or university" /></x-slot:tools>
        <thead><tr><th scope="col">Program</th><th scope="col">University</th><th scope="col">Billed Students by Semester</th></tr></thead>
        <tbody>
        @forelse ($programs as $program)
            <tr>
                <td><span class="fw-bold">{{ $program->program }}</span><span class="d-block small text-muted">{{ $program->session }}</span></td>
                <td>{{ $program->university ?? '—' }}</td>
                <td>
                    <div class="d-flex flex-wrap gap-2">
                        @forelse ($semesters->get($program->id, []) as $number => $count)
                            <a href="{{ route('finance.semester-billing.show', [$program->id, $number]) }}" @class(['btn btn-sm', $count->billed < $count->students ? 'btn-primary' : 'btn-outline-primary'])>Semester {{ $number }}: {{ $count->billed }} / {{ $count->students }}</a>
                        @empty
                            <span class="text-muted">No students in a semester</span>
                        @endforelse
                    </div>
                </td>
            </tr>
        @empty
            <x-directory-empty columns="3" title="No Programs Found" icon="ti-list-search" />
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection
