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

        <x-directory-table title="Designation Directory" :records="$designations" record-label="designation">
            <x-slot:tools>
                <x-directory-search :action="route('designations.index')" placeholder="Search title, code, or grade scale" :show-clear="false">
                    <select name="status" class="form-select w-auto" aria-label="Filter by Status">
                        <option value="">All Statuses</option>
                        <option value="active" @selected(request('status') === 'active')>Active</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                    </select>
                </x-directory-search>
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
                                    <div class="action-group">@if($designation->trashed())<form method="POST" action="{{ route('designations.restore', $designation->id) }}" data-confirm-restore="Restore this designation?">@csrf<button type="submit" class="action-btn action-success" title="Restore Designation" aria-label="Restore Designation"><i class="ti ti-restore" aria-hidden="true"></i></button></form>@else<a href="{{ route('designations.edit', $designation) }}" class="action-btn" title="Edit Designation" aria-label="Edit Designation"><i class="ti ti-edit" aria-hidden="true"></i></a>
                                    <form action="{{ route('designations.destroy', $designation) }}"
                                          method="POST"
                                          class="d-inline"
                                          data-confirm-delete="Delete this designation?">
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
