@extends('layouts.app')

@section('title', 'Session Programs')
@section('page-title', 'Session Programs')

@section('content')
    <div class="content">

        <x-page-header
                title="Session Programs"
                subtitle="Manage academic programs offered under each academic session."
        />

        @include('partials.alerts')

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">All Session Programs</h5>
            <a href="{{ route('session-programs.create') }}" class="btn btn-primary">
                <i class="ti ti-plus"></i> Assign Program
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('session-programs.index') }}" class="row g-2 mb-3">
                    <div class="col-md-5 col-lg-4">
                        <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Search session or program..."
                                value="{{ $search ?? '' }}"
                        >
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">Search</button>
                        <a href="{{ route('session-programs.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Academic Session</th>
                            <th>Session Code</th>
                            <th>Program</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($sessionPrograms as $index => $item)
                            <tr>
                                <td>{{ $sessionPrograms->firstItem() + $index }}</td>
                                <td>{{ $item->academicSession->name ?? 'N/A' }}</td>
                                <td>{{ $item->academicSession->code ?? '-' }}</td>
                                <td>
                                    {{ $item->program->name ?? 'N/A' }}
                                    @if(!empty($item->program->code))
                                        <span class="text-muted small">({{ $item->program->code }})</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('session-programs.show', $item) }}" class="btn btn-sm btn-outline-secondary" title="View">
                                            <i class="ti ti-eye"></i>
                                        </a>
                                        <a href="{{ route('session-programs.edit', $item) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                            <i class="ti ti-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('session-programs.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to remove this session program?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No session programs found.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                @if($sessionPrograms->hasPages())
                    <div class="mt-3">
                        {{ $sessionPrograms->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>

    </div>
@endsection