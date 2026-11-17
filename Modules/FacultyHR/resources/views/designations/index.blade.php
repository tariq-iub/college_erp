@extends('layouts.app')

@section('title', 'Designations')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0">Employees Designations</h4>
                <small class="text-muted">Manage academic and administrative job titles and grade scales</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('facultyhr.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-users me-1"></i> Employees
                </a>
                <a href="{{ route('designations.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Add Designation
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <form method="GET" action="{{ route('designations.index') }}" class="row g-2 align-items-center">
                    <div class="col-md-4">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               class="form-control form-control-sm"
                               placeholder="Search by title, code, or grade scale...">
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select form-select-sm">
                            <option value="">All Statuses</option>
                            <option value="active" @selected(request('status') === 'active')>Active</option>
                            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-sm btn-outline-secondary">Filter</button>
                        @if(request()->hasAny(['search', 'status']))
                            <a href="{{ route('designations.index') }}" class="btn btn-sm btn-link text-decoration-none">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                        <tr>
                            <th>Code</th>
                            <th>Title</th>
                            <th>Grade / Scale</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($designations as $designation)
                            <tr>
                                <td class="fw-semibold">{{ $designation->code ?? '—' }}</td>
                                <td>{{ $designation->title }}</td>
                                <td>{{ $designation->scale ?? '—' }}</td>
                                <td>{{ Str::limit($designation->description, 60) ?? '—' }}</td>
                                <td>
                                    <span class="badge bg-{{ $designation->is_active ? 'success' : 'secondary' }}">
                                        {{ $designation->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('designations.edit', $designation) }}" class="btn btn-sm btn-outline-warning">
                                        Edit
                                    </a>
                                    <form action="{{ route('designations.destroy', $designation) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Delete this designation?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    No designations found.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($designations->hasPages())
                <div class="card-footer bg-white">
                    {{ $designations->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection