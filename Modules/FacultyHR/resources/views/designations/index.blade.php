@extends('layouts.app')

@section('title', 'Designations')

@section('content')
    <div class="container-fluid py-4">
        <x-page-header title="Employee Designations" subtitle="Manage academic and administrative job titles and grade scales." :show-deleted="true">
            <x-slot:actions><div class="d-flex flex-wrap gap-2">
                <a href="{{ route('facultyhr.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-users me-1"></i> Employees
                </a>
                <a href="{{ route('designations.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Add Designation
                </a>
            </div></x-slot:actions>
        </x-page-header>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <x-directory-table title="Designation Directory" :records="$designations" record-label="designation">
            <x-slot:tools>
                <form method="GET" action="{{ route('designations.index') }}" class="row g-2 align-items-center">
                    @if(request()->boolean('show_deleted'))<input type="hidden" name="show_deleted" value="1">@endif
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
                        <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="ti ti-search me-1" aria-hidden="true"></i>Search</button>
                        @if(request()->hasAny(['search', 'status']))
                            <a href="{{ route('designations.index', request()->boolean('show_deleted') ? ['show_deleted' => 1] : []) }}" class="btn btn-sm btn-link text-decoration-none">Reset</a>
                        @endif
                    </div>
                </form>
            </x-slot:tools>
                        <thead class="table-light">
                        <tr>
                            <th scope="col">Code</th><th scope="col">Title</th><th scope="col">Grade / Scale</th><th scope="col">Description</th><th scope="col">Status</th><th scope="col" class="text-end">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($designations as $designation)
                            <tr @class(['table-light' => $designation->trashed()])>
                                <td class="fw-semibold">{{ $designation->code ?? '—' }}</td>
                                <td>{{ $designation->title }}</td>
                                <td>{{ $designation->scale ?? '—' }}</td>
                                <td>{{ Str::limit($designation->description, 60) ?? '—' }}</td>
                                <td>
                                    @if($designation->trashed()) <x-status-badge label="Deleted" /> @else <x-status-badge :active="$designation->is_active" /> @endif
                                </td>
                                <td class="text-end">
                                    <div class="action-group">@if($designation->trashed())<form method="POST" action="{{ route('designations.restore', $designation->id) }}" onsubmit="return confirm('Restore this designation?')">@csrf<button type="submit" class="action-btn action-success" title="Restore Designation" aria-label="Restore Designation"><i class="ti ti-restore" aria-hidden="true"></i></button></form>@else<a href="{{ route('designations.edit', $designation) }}" class="action-btn" title="Edit Designation" aria-label="Edit Designation"><i class="ti ti-edit" aria-hidden="true"></i></a>
                                    <form action="{{ route('designations.destroy', $designation) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Delete this designation?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn action-danger" title="Delete Designation" aria-label="Delete Designation"><i class="ti ti-trash" aria-hidden="true"></i></button>
                                    </form>
                                    @endif</div>
                                </td>
                            </tr>
                        @empty
                            <x-directory-empty columns="6" title="No Designations Found" icon="ti-list-search">Adjust the filters to broaden your search.</x-directory-empty>
                        @endforelse
                        </tbody>
        </x-directory-table>
    </div>
@endsection
