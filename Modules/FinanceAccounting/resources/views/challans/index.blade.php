@extends('layouts.app')

@section('title', 'Fee Challans')

@section('content')
    <div class="container-fluid py-4">
        <x-page-header title="Fee Challans" subtitle="View, print, and collect student fee vouchers." :show-deleted="true">
            <x-slot:actions><div class="d-flex flex-wrap gap-2">
                <a href="{{ route('enrollments.index') }}" class="btn btn-outline-secondary">Enrollments</a>
                <a href="{{ route('challans.create') }}" class="btn btn-primary">+ Generate Challan</a>
            </div></x-slot:actions>
        </x-page-header>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <x-directory-table title="Challan Directory" :records="$challans" record-label="challan">
            <x-slot:tools>
                <form method="GET" action="{{ route('challans.index') }}" class="row g-2">
                    @if(request()->boolean('show_deleted'))<input type="hidden" name="show_deleted" value="1">@endif
                    <div class="col-md-4">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search Challan No, Roll No, or Student...">
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select form-select-sm">
                            <option value="">All Statuses</option>
                            <option value="unpaid" @selected(request('status') === 'unpaid')>Unpaid</option>
                            <option value="partial" @selected(request('status') === 'partial')>Partial</option>
                            <option value="paid" @selected(request('status') === 'paid')>Paid</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="ti ti-search me-1" aria-hidden="true"></i>Search</button>
                        @if (request()->filled('search') || request()->filled('status'))<a href="{{ route('challans.index', request()->boolean('show_deleted') ? ['show_deleted' => 1] : []) }}" class="btn btn-sm btn-link">Clear Filters</a>@endif
                    </div>
                </form>
            </x-slot:tools>
                    <thead class="table-light">
                    <tr>
                        <th scope="col">Challan No</th><th scope="col">Student / Roll No</th><th scope="col">Program</th><th scope="col">Due Date</th><th scope="col" class="text-end">Total</th><th scope="col" class="text-end">Balance</th><th scope="col">Status</th><th scope="col" class="text-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($challans as $challan)
                        <tr @class(['table-light' => $challan->trashed()])>
                            <td class="fw-semibold">{{ $challan->challan_no }}</td>
                            <td>
                                <div>{{ trim(($challan->enrollment?->student?->first_name ?? '') . ' ' . ($challan->enrollment?->student?->last_name ?? '')) ?: '—' }}</div>
                                <small class="text-muted">{{ $challan->enrollment?->roll_no }}</small>
                            </td>
                            <td>{{ $challan->enrollment?->sessionProgram?->program?->title }}</td>
                            <td>{{ $challan->due_date->format('d M, Y') }}</td>
                            <td class="text-end">{{ number_format($challan->total_amount, 2) }}</td>
                            <td class="text-end fw-semibold text-danger">{{ number_format($challan->balance, 2) }}</td>
                            <td>
                                @if($challan->trashed()) <x-status-badge label="Deleted" /> @else <x-status-badge :active="$challan->status === 'paid' ? true : null" :label="ucfirst($challan->status)" /> @endif
                            </td>
                            <td class="text-end">
                                @unless($challan->trashed())<div class="action-group"><a href="{{ route('challans.show', $challan) }}" class="action-btn" title="View Challan" aria-label="View Challan"><i class="ti ti-eye" aria-hidden="true"></i></a>
                                <a href="{{ route('challans.print', $challan) }}" target="_blank" rel="noopener" class="action-btn" title="Print Challan" aria-label="Print Challan"><i class="ti ti-printer" aria-hidden="true"></i></a>
                                @if ($challan->status !== 'paid')
                                    <a href="{{ route('payments.create', ['challan_id' => $challan->id]) }}" class="action-btn action-success" title="Collect Payment" aria-label="Collect Payment"><i class="ti ti-cash" aria-hidden="true"></i></a>
                                @endif
                                </div>@endunless
                            </td>
                        </tr>
                    @empty
                        <x-directory-empty columns="8" title="No Challans Found" icon="ti-file-off">Adjust the filters to broaden your search.</x-directory-empty>
                    @endforelse
                    </tbody>
        </x-directory-table>
    </div>
@endsection
