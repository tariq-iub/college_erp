@extends('layouts.app')

@section('title', 'Employees')
@section('page-title', 'Employees')

@section('content')
    <div class="content">
        <x-page-header title="Employees" subtitle="Manage faculty and staff records, pictures, designations, and statuses." :show-deleted="true">
            <x-slot:actions><div class="d-flex flex-wrap gap-2">
                <a href="{{ route('designations.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-id-badge me-1"></i> Designations
                </a>
                <a href="{{ route('facultyhr.create') }}" class="btn btn-primary">
                    <i class="ti ti-plus me-2" aria-hidden="true"></i>Add Employee
                </a>
            </div></x-slot:actions>
        </x-page-header>

        @include('partials.alerts')
        <x-directory-table title="Employee Directory" :records="$employees" record-label="employee">
            <x-slot:tools>
                <x-directory-search :action="route('facultyhr.index')" placeholder="Search employees" :show-clear="false">
                        <select name="designation_id" class="form-select w-auto" aria-label="Filter by Designation">
                            <option value="">All Designations</option>
                            @foreach ($designations as $designation)
                                <option value="{{ $designation->id }}" @selected(request('designation_id') == $designation->id)>
                                    {{ $designation->title }}
                                </option>
                            @endforeach
                        </select>
                        <select name="status" class="form-select w-auto" aria-label="Filter by Status">
                            <option value="">All Statuses</option>
                            <option value="active" @selected(request('status') === 'active')>Active</option>
                            <option value="on_leave" @selected(request('status') === 'on_leave')>On Leave</option>
                            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                        </select>
                        @if(request()->hasAny(['search', 'designation_id', 'status']))
                            <a href="{{ route('facultyhr.index', request()->boolean('show_deleted') ? ['show_deleted' => 1] : []) }}" class="btn btn-outline-secondary">Clear</a>
                        @endif
                </x-directory-search>
            </x-slot:tools>
                        <thead>
                        <tr>
                            <th scope="col">Employee</th><th scope="col">Employee ID</th><th scope="col">Designation</th><th scope="col">Contact</th><th scope="col">Status</th><th scope="col" class="text-end">Created</th><th scope="col" class="text-end">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($employees as $employee)
                            <tr @class(['table-light' => $employee->trashed()])>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($employee->photo_url)
                                            <img src="{{ $employee->photo_url }}"
                                                 alt="{{ $employee->name }}"
                                                 class="rounded-circle border"
                                                 style="width: 44px; height: 44px; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center border"
                                                 style="width: 44px; height: 44px; font-size: 0.9rem;">
                                                {{ strtoupper(substr($employee->name, 0, 2)) }}
                                            </div>
                                        @endif
                                        <div>
                                            @if($employee->trashed())<span class="fw-semibold">{{ $employee->name }}</span>@else<a href="{{ route('facultyhr.show', $employee) }}" class="fw-semibold text-decoration-none text-dark">
                                                {{ $employee->name }}
                                            </a>@endif
                                            <div class="small text-muted">{{ $employee->qualification ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $employee->employee_code }}</div>
                                    @if ($employee->department)
                                        <small class="text-muted">{{ $employee->department }}</small>
                                    @endif
                                </td>
                                <td>
                                    <div>{{ $employee->designation->title ?? 'Unassigned' }}</div>
                                    @if ($employee->designation?->scale)
                                        <small class="text-muted">Scale {{ $employee->designation->scale }}</small>
                                    @endif
                                </td>
                                <td>
                                    <div>{{ $employee->email }}</div>
                                    <small class="text-muted">{{ $employee->phone ?? '—' }}</small>
                                </td>
                                <td>
                                    @if($employee->trashed()) <x-status-badge label="Deleted" /> @else <x-status-badge :active="$employee->status === 'active' ? true : ($employee->status === 'inactive' ? false : null)" :label="\Illuminate\Support\Str::headline($employee->status)" /> @endif
                                </td>
                                <td class="text-end text-nowrap">@if($employee->created_at)<span class="d-block">{{ $employee->created_at->format(setting('date_format', 'd-m-Y')) }}</span><span class="text-secondary small"><i class="ti ti-clock me-1" aria-hidden="true"></i>{{ $employee->created_at->format(setting('time_format', 'H:i')) }}</span>@else<span class="text-secondary">—</span>@endif</td>
                                <td class="text-end">
                                    <div class="action-group">@if($employee->trashed())<form method="POST" action="{{ route('facultyhr.restore', $employee->id) }}" data-confirm-restore="Restore this employee?">@csrf<button type="submit" class="action-btn action-success" title="Restore Employee" aria-label="Restore Employee"><i class="ti ti-restore" aria-hidden="true"></i></button></form>@else
                                    <div class="dropdown">
                                        <button type="button" class="action-btn" data-bs-toggle="dropdown" data-bs-config='{"popperConfig":{"strategy":"fixed"}}' aria-expanded="false" title="Employee Records" aria-label="Employee Records for {{ $employee->name }}"><i class="ti ti-dots" aria-hidden="true"></i></button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a class="dropdown-item" href="{{ route('facultyhr.documents.index', $employee) }}"><i class="ti ti-folder me-2" aria-hidden="true"></i>Employee Documents</a></li>
                                            @if (! $employee->user_id)
                                                <li><a class="dropdown-item" href="#employee-login-{{ $employee->id }}" data-bs-toggle="modal" data-bs-target="#employee-login-{{ $employee->id }}"><i class="ti ti-user-plus me-2" aria-hidden="true"></i>Create Login</a></li>
                                            @endif
                                        </ul>
                                    </div>
                                    <a href="{{ route('facultyhr.show', $employee) }}" class="action-btn" title="View Employee" aria-label="View Employee"><i class="ti ti-eye" aria-hidden="true"></i></a>
                                    <a href="{{ route('facultyhr.edit', $employee) }}" class="action-btn" title="Edit Employee" aria-label="Edit Employee"><i class="ti ti-edit" aria-hidden="true"></i></a>
                                    <form action="{{ route('facultyhr.destroy', $employee) }}"
                                          method="POST"
                                          class="d-inline"
                                          data-confirm-delete="Delete this employee record?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn action-danger" title="Delete Employee" aria-label="Delete Employee"><i class="ti ti-trash" aria-hidden="true"></i></button>
                                    </form>
                                    @endif</div>
                                </td>
                            </tr>
                        @empty
                            <x-directory-empty columns="7" title="No Employees Found" icon="ti-users-off">Adjust the filters to broaden your search.</x-directory-empty>
                        @endforelse
                        </tbody>
        </x-directory-table>
        @foreach ($employees as $employee)
            @if (! $employee->trashed() && ! $employee->user_id)
                @include('facultyhr::employees.partials.login-modal', ['employee' => $employee, 'loginRoles' => $loginRoles])
            @endif
        @endforeach
    </div>
@endsection

@if ($errors->any() && old('_login_employee'))
    @push('scripts')
        <script>document.addEventListener('DOMContentLoaded', () => { const modal = document.getElementById(@json('employee-login-'.old('_login_employee'))); if (modal) bootstrap.Modal.getOrCreateInstance(modal).show(); });</script>
    @endpush
@endif
