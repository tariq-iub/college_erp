@extends('layouts.app')

@section('title', 'Session Programs')
@section('page-title', 'Session Programs')

@section('content')
    <div class="content">

        <x-page-header
                title="Session Programs"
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

        <x-directory-table title="All Session Programs" :records="$sessionPrograms" record-label="assignment">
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
                    <div class="col-auto">
                        @if(request()->boolean('show_deleted'))<input type="hidden" name="show_deleted" value="1">@endif
                        <button type="submit" class="btn btn-primary"><i class="ti ti-search me-2" aria-hidden="true"></i>Search</button>
                        <a href="{{ route('session-programs.index', request()->boolean('show_deleted') ? ['show_deleted' => 1] : []) }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </x-slot:tools>
            <thead class="table-light">
            <tr>
                <th scope="col">#</th>
                <th scope="col">Academic Session</th>
                <th scope="col">Session Code</th>
                <th scope="col">Program</th>
                <th scope="col">Affiliated University</th>
                <th scope="col">Allowed Seats</th>
                <th scope="col">Letter</th>
                <th scope="col">Status</th>
                <th scope="col" class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse($sessionPrograms as $index => $item)
                <tr @class(['table-light' => $item->trashed()])>
                    <td>{{ $sessionPrograms->firstItem() + $index }}</td>
                    <td>{{ $item->academicSession->name ?? 'N/A' }}</td>
                    <td>{{ $item->academicSession->code ?? '-' }}</td>
                    <td>
                        {{ $item->program->title ?? 'N/A' }}
                        @if(!empty($item->program->code))
                            <span class="text-muted small">({{ $item->program->code }})</span>
                        @endif
                    </td>
                    <td>{{ $item->university->name ?? 'N/A' }}</td>
                    <td>{{ $item->allowed_seats }}</td>
                    <td>
                        @if ($letter = $item->media->first())
                            <button type="button" class="p-0 border rounded bg-white"
                                    data-bs-toggle="modal" data-bs-target="#letter-modal-{{ $item->id }}"
                                    aria-label="View letter for {{ $item->program->title ?? 'session program' }}">
                                <img src="{{ $letter->url }}" alt="" class="rounded"
                                     style="width: 42px; height: 56px; object-fit: cover;">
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
                                <form method="POST" action="{{ route('session-programs.restore', $item->id) }}" onsubmit="return confirm('Restore this session program?');">@csrf<button type="submit" class="action-btn action-success" title="Restore Session Program" aria-label="Restore Session Program"><i class="ti ti-restore" aria-hidden="true"></i></button></form>
                            @else
                            <a href="{{ route('session-programs.show', $item) }}" class="action-btn" title="View">
                                <i class="ti ti-eye"></i>
                            </a>
                            <a href="{{ route('session-programs.edit', $item) }}" class="action-btn" title="Edit">
                                <i class="ti ti-edit"></i>
                            </a>
                            <form method="POST" action="{{ route('session-programs.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to remove this session program?');">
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
                <x-directory-empty columns="9" title="No Session Programs Found" icon="ti-list-search" />
            @endforelse
            </tbody>
        </x-directory-table>

        @foreach ($sessionPrograms as $item)
            @if ($letter = $item->media->first())
                <div class="modal fade" id="letter-modal-{{ $item->id }}" tabindex="-1"
                     aria-labelledby="letter-title-{{ $item->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h2 class="modal-title" id="letter-title-{{ $item->id }}">Affiliation or Renewal Letter</h2>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body bg-light text-center">
                                <img src="{{ $letter->url }}" alt="Affiliation or renewal letter for {{ $item->program->title ?? 'session program' }}"
                                     class="img-fluid rounded border bg-white p-2">
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
@endsection
