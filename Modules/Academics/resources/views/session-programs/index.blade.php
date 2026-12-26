@extends('layouts.app')

@section('title', 'Affiliated Programs')
@section('page-title', 'Affiliated Programs')

@section('content')
    <div class="content">

        <x-page-header
                title="Affiliated Programs"
                subtitle="Manage academic programs offered under each academic session."
                :show-deleted="true"
        >
            <x-slot:actions>
                <a href="{{ route('session-programs.create') }}" class="btn btn-primary">
                    <i class="ti ti-plus" aria-hidden="true"></i> Assign Program
                </a>
            </x-slot:actions>
        </x-page-header>

        @include('partials.alerts')

        <x-directory-table title="Affiliated Programs Directory" :records="$sessionPrograms" record-label="assignment" count-position="header-right">
            <x-slot:tools>
                <form method="GET" action="{{ route('session-programs.index') }}" class="d-flex flex-wrap justify-content-end gap-2 ms-auto">
                    <div>
                        <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Search session, program, or university..."
                                value="{{ $search ?? '' }}"
                        >
                    </div>
                    <div>
                        <select name="affiliation" class="form-select" aria-label="Affiliation">
                            <option value="">All Affiliations</option>
                            @foreach (['renewal_due' => 'Renewal Due', 'expired' => 'Expired', 'none' => 'No Approval Recorded'] as $value => $label)
                                <option value="{{ $value }}" @selected($affiliation === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto">
                        @if(request()->boolean('show_deleted'))<input type="hidden" name="show_deleted" value="1">@endif
                        <button type="submit" class="btn btn-primary"><i class="ti ti-search me-2" aria-hidden="true"></i>Search</button>
                        <a href="{{ route('session-programs.index', request()->boolean('show_deleted') ? ['show_deleted' => 1] : []) }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </x-slot:tools>
            <thead class="table-light">
            <tr>
                <th scope="col">Program</th>
                <th scope="col">Affiliated University</th>
                <th scope="col" class="text-center">Seats Filled</th>
                <th scope="col">Letter</th>
                <th scope="col">Status</th>
                <th scope="col" class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse($sessionPrograms as $item)
                <tr @class(['table-light' => $item->trashed()])>
                    <td>
                        @if ($item->program && ! $item->program->trashed())
                            <a class="fw-bold" href="{{ route('academics.programs.edit', $item->program_id) }}">{{ $item->program->title }}</a>
                        @else
                            <span class="fw-bold">{{ $item->program->title ?? 'N/A' }}</span>
                        @endif
                        <span class="d-block small text-muted">{{ $item->academicSession->code ?? '—' }} | {{ $item->academicSession->name ?? '—' }}</span>
                    </td>
                    <td>
                        {{ $item->university->name ?? 'N/A' }}
                        @if ($universityDetails = ($item->university?->address ?: $item->university?->website))
                            <span class="d-block small text-muted">{{ $universityDetails }}</span>
                        @endif
                        @if ($record = $item->currentAffiliation)
                            <span class="d-flex flex-wrap align-items-center gap-2 mt-1">
                                <x-status-badge :active="$record->badge()" :label="Str::headline($record->state())" />
                                @if ($record->valid_until)<span class="small text-muted">Until {{ format_date($record->valid_until) }}</span>@endif
                            </span>
                        @endif
                    </td>
                    <td @class(['text-center', 'text-danger fw-bold' => $item->allowed_seats && $occupiedSeats[$item->id] > $item->allowed_seats])>{{ $occupiedSeats[$item->id] }} / {{ $item->allowed_seats }}</td>
                    <td>
                        @if ($letter = $item->getFirstMedia())
                            <button type="button" class="p-0 border rounded bg-white"
                                    data-bs-toggle="modal" data-bs-target="#letter-modal-{{ $item->id }}"
                                    aria-label="View letter for {{ $item->program->title ?? 'session program' }}">
                                @if ($letter->isPdf())
                                    <span class="d-flex align-items-center justify-content-center text-danger" style="width: 42px; height: 56px;"><i class="ti ti-file-type-pdf fs-2" aria-hidden="true"></i></span>
                                @else
                                <img src="{{ $letter->url }}" alt="" class="rounded" loading="lazy"
                                     style="width: 42px; height: 56px; object-fit: cover;">
                                @endif
                            </button>
                        @else
                            <span class="text-secondary">—</span>
                        @endif
                    </td>
                    <td>
                        @if ($item->trashed()) <x-status-badge label="Deleted" /> @else <x-status-badge :active="$item->is_active" /> @endif
                    </td>
                    <td class="text-end">
                        <div class="action-group">
                            @if ($item->trashed())
                                <form method="POST" action="{{ route('session-programs.restore', $item->id) }}" data-confirm-restore="Restore this session program?">@csrf<button type="submit" class="action-btn action-success" title="Restore Session Program" aria-label="Restore Session Program"><i class="ti ti-restore" aria-hidden="true"></i></button></form>
                            @else
                            <a href="{{ route('session-programs.show', $item) }}" class="action-btn" title="View">
                                <i class="ti ti-eye"></i>
                            </a>
                            <a href="{{ route('session-programs.edit', $item) }}" class="action-btn" title="Edit">
                                <i class="ti ti-edit"></i>
                            </a>
                            <form method="POST" action="{{ route('session-programs.destroy', $item) }}" class="d-inline" data-confirm-delete="Are you sure you want to remove this session program?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn action-danger" title="Delete">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <x-directory-empty columns="6" title="No Affiliated Programs Found" icon="ti-list-search" />
            @endforelse
            </tbody>
        </x-directory-table>

        @foreach ($sessionPrograms as $item)
            @if ($letter = $item->getFirstMedia())
                <div class="modal fade" id="letter-modal-{{ $item->id }}" tabindex="-1"
                     aria-labelledby="letter-title-{{ $item->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h2 class="modal-title" id="letter-title-{{ $item->id }}">Affiliation or Renewal Letter</h2>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body bg-light text-center">
                                @if ($letter->isPdf())
                                    <iframe src="{{ $letter->url }}" title="Affiliation or renewal letter for {{ $item->program->title ?? 'session program' }}"
                                            loading="lazy" class="w-100 rounded border bg-white" style="height: 75vh;"></iframe>
                                @else
                                <img src="{{ $letter->url }}" alt="Affiliation or renewal letter for {{ $item->program->title ?? 'session program' }}"
                                     class="img-fluid rounded border bg-white p-2">
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
@endsection
