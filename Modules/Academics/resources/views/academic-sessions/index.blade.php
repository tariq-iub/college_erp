@extends('layouts.app')

@section('title', 'Academic Sessions')
@section('page-title', 'Academic Sessions')

@section('content')
<div class="content">

    <x-page-header
        title="Academic Sessions"
        subtitle="Manage academic sessions, current session and session history."
        :show-deleted="true"
    >
        <x-slot:actions>
            <a href="{{ route('sessions.create') }}" class="btn btn-primary">
                <i class="ti ti-plus" aria-hidden="true"></i> Create Session
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <x-directory-table title="All Academic Sessions" :records="$sessions" record-label="session" class="mb-4">
        <x-slot:tools>
            <form method="GET"
                  action="{{ route('sessions.index') }}"
                  class="d-flex flex-wrap justify-content-end gap-2 ms-auto">
                @if(request()->boolean('show_deleted'))<input type="hidden" name="show_deleted" value="1">@endif

                <div>
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search session name or code..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-auto">
                    <button class="btn btn-primary"><i class="ti ti-search me-2" aria-hidden="true"></i>Search</button>
                    <a href="{{ route('sessions.index', request()->boolean('show_deleted') ? ['show_deleted' => 1] : []) }}"
                       class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </x-slot:tools>
        <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Session Name</th>
                            <th scope="col">Code</th>
                            <th scope="col">Intake</th>
                            <th scope="col">Start Date</th>
                            <th scope="col">End Date</th>
                            <th scope="col">Current</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($sessions as $session)
                        <tr>
                            <td>{{ $sessions->firstItem() + $loop->index }}</td>
                            <td>{{ $session->name }}</td>
                            <td>{{ $session->code }}</td>
                            <td>{{ \Modules\Academics\Models\AcademicSession::INTAKE_TYPES[$session->intake_type] ?? '—' }}</td>

                            <td>
                                {{ $session->start_date?->format(setting('date_format', 'd-m-Y')) ?? '-' }}
                            </td>

                            <td>
                                {{ $session->end_date?->format(setting('date_format', 'd-m-Y')) ?? '-' }}
                            </td>

                            <td>
                                <x-status-badge :active="$session->is_current ? true : null" :label="$session->is_current ? 'Current' : 'No'" />
                            </td>

                            <td>
                                <x-status-badge :active="$session->is_active" />
                            </td>

                            <td class="text-end">
                                <div class="action-group">

                                    <a href="{{ route('sessions.show', $session) }}"
                                       class="action-btn"
                                       title="View">
                                        <i class="ti ti-eye"></i>
                                    </a>

                                    <a href="{{ route('sessions.edit', $session) }}"
                                       class="action-btn"
                                       title="Edit">
                                        <i class="ti ti-edit"></i>
                                    </a>

                                    <form method="POST"
                                          action="{{ route('sessions.destroy', $session) }}"
                                          data-confirm-delete="Move this session to trash?" data-confirm-button="Move to Trash">
                                        @csrf
                                        @method('DELETE')

                                        <button class="action-btn text-danger"
                                                title="Delete">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <x-directory-empty columns="9" title="No Academic Sessions Found" icon="ti-calendar-off" />
                    @endforelse
                    </tbody>
    </x-directory-table>

    @if(request()->boolean('show_deleted'))
    <x-directory-table title="Deleted Sessions (Trash)" :records="$trashedSessions" record-label="session">
        <thead>
                        <tr>
                            <th scope="col">Session</th>
                            <th scope="col">Code</th>
                            <th scope="col">Deleted At</th>
                            <th scope="col" class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($trashedSessions as $session)
                        <tr>
                            <td>{{ $session->name }}</td>
                            <td>{{ $session->code }}</td>
                            <td>{{ $session->deleted_at?->format(setting('date_format', 'd-m-Y').' '.setting('time_format', 'H:i')) }}</td>

                            <td class="text-end">
                                <form method="POST"
                                      action="{{ route('sessions.restore', $session->id) }}"
                                      data-confirm-restore="Restore this session?"
                                      class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-success">
                                        Restore
                                    </button>
                                </form>

                                <form method="POST"
                                      action="{{ route('sessions.force-delete', $session->id) }}"
                                      class="d-inline"
                                      data-confirm-delete="This session will be permanently deleted. This action cannot be undone." data-confirm-title="Permanently Delete Session?" data-confirm-button="Delete Permanently">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger">
                                        Delete Permanently
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <x-directory-empty columns="4" title="Trash Is Empty" icon="ti-trash" />
                    @endforelse
                    </tbody>
    </x-directory-table>
    @endif
</div>
@endsection
