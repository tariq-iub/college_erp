@extends('layouts.app')

@section('title', 'Academic Sessions')
@section('page-title', 'Academic Sessions')

@section('content')
<div class="content">

    <x-page-header
        title="Academic Sessions"
        subtitle="Manage academic sessions, current session and session history."
    />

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

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5>All Academic Sessions</h5>

        <a href="{{ route('academic-structure.sessions.create') }}"
           class="btn btn-primary">
            <i class="ti ti-plus"></i> Create Session
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">

            <form method="GET"
                  action="{{ route('academic-structure.sessions.index') }}"
                  class="row g-2 mb-3">

                <div class="col-md-5">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search session name or code..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-auto">
                    <button class="btn btn-primary">Search</button>
                    <a href="{{ route('academic-structure.sessions.index') }}"
                       class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Session Name</th>
                            <th>Code</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Current</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($sessions as $session)
                        <tr>
                            <td>{{ $sessions->firstItem() + $loop->index }}</td>
                            <td>{{ $session->name }}</td>
                            <td>{{ $session->code }}</td>

                            <td>
                                {{ $session->start_date?->format('d M Y') ?? '-' }}
                            </td>

                            <td>
                                {{ $session->end_date?->format('d M Y') ?? '-' }}
                            </td>

                            <td>
                                @if($session->is_current)
                                    <span class="badge bg-success">Current</span>
                                @else
                                    <span class="badge bg-secondary">No</span>
                                @endif
                            </td>

                            <td>
                                @if($session->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>

                            <td class="text-end">
                                <div class="action-group">

                                    <a href="{{ route('academic-structure.sessions.show', $session) }}"
                                       class="action-btn"
                                       title="View">
                                        <i class="ti ti-eye"></i>
                                    </a>

                                    <a href="{{ route('academic-structure.sessions.edit', $session) }}"
                                       class="action-btn"
                                       title="Edit">
                                        <i class="ti ti-edit"></i>
                                    </a>

                                    <form method="POST"
                                          action="{{ route('academic-structure.sessions.destroy', $session) }}"
                                          onsubmit="return confirm('Move this session to trash?')">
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
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                No academic sessions found.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            {{ $sessions->links() }}

        </div>
    </div>

    {{-- Trash --}}
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Deleted Sessions (Trash)</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Session</th>
                            <th>Code</th>
                            <th>Deleted At</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($trashedSessions as $session)
                        <tr>
                            <td>{{ $session->name }}</td>
                            <td>{{ $session->code }}</td>
                            <td>{{ $session->deleted_at?->format('d M Y h:i A') }}</td>

                            <td class="text-end">
                                <form method="POST"
                                      action="{{ route('academic-structure.sessions.restore', $session->id) }}"
                                      class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-success">
                                        Restore
                                    </button>
                                </form>

                                <form method="POST"
                                      action="{{ route('academic-structure.sessions.force-delete', $session->id) }}"
                                      class="d-inline"
                                      onsubmit="return confirm('Permanently delete this session?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger">
                                        Delete Permanently
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">
                                Trash is empty.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            {{ $trashedSessions->links() }}
        </div>
    </div>

</div>
@endsection
