@extends('layouts.app')

@section('title', 'Challan Directory')

@section('content')
    <div class="container-fluid py-4">
        <x-page-header title="Challan Directory" subtitle="View, print, and collect student fee vouchers." :show-deleted="true">
            <x-slot:actions><div class="d-flex flex-wrap gap-2">
                <a href="{{ route('finance.ledgers.index') }}" class="btn btn-outline-secondary">Student Ledgers</a>
            </div></x-slot:actions>
        </x-page-header>

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card filter-card mb-4">
            <div class="card-header"><h2 class="fs-17 mb-1">Filter Challans</h2><p class="text-secondary small mb-0">Narrow the challan list by student, status, program, session, or due date.</p></div>
            <div class="card-body">
                <form method="GET" action="{{ route('challans.index') }}" class="row g-3 align-items-end">
                    @if(request()->boolean('show_deleted'))<input type="hidden" name="show_deleted" value="1">@endif
                    <div class="col-md-6 col-xl-3"><label for="search" class="form-label">Search</label><input id="search" type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Challan Number, Student, CNIC, or Roll Number"></div>
                    <div class="col-md-6 col-xl-2"><label for="status" class="form-label">Status</label><select id="status" name="status" class="form-select"><option value="">All Statuses</option>@foreach(['unpaid' => 'Unpaid', 'partial' => 'Partial', 'paid' => 'Paid', 'cancelled' => 'Cancelled'] as $value => $label)<option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>@endforeach</select></div>
                    <div class="col-md-6 col-xl-3"><label for="program_id" class="form-label">Program</label><select id="program_id" name="program_id" class="form-select"><option value="">All Programs</option>@foreach($programs as $program)<option value="{{ $program->id }}" @selected((string) request('program_id') === (string) $program->id)>{{ $program->title }}</option>@endforeach</select></div>
                    <div class="col-md-6 col-xl-2"><label for="session_id" class="form-label">Academic Session</label><select id="session_id" name="session_id" class="form-select"><option value="">All Sessions</option>@foreach($sessions as $session)<option value="{{ $session->id }}" @selected((string) request('session_id') === (string) $session->id)>{{ $session->name }}</option>@endforeach</select></div>
                    <div class="col-md-6 col-xl-2"><label for="due_from" class="form-label">Due From</label><input id="due_from" name="due_from" type="date" class="form-control" value="{{ request('due_from') }}"></div>
                    <div class="col-md-6 col-xl-2"><label for="due_to" class="form-label">Due To</label><input id="due_to" name="due_to" type="date" class="form-control" value="{{ request('due_to') }}"></div>
                    <div class="col-12 col-xl-4 ms-xl-auto d-flex flex-wrap justify-content-xl-end gap-2 filter-actions"><a href="{{ route('challans.index', request()->boolean('show_deleted') ? ['show_deleted' => 1] : []) }}" class="btn btn-outline-secondary">Clear Filters</a><button type="submit" class="btn btn-primary"><i class="ti ti-filter me-2" aria-hidden="true"></i>Apply Filters</button></div>
                </form>
            </div>
        </div>
        <x-directory-table title="Challan Listing" :records="$challans" record-label="challan" count-position="header-right">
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
                                @if($challan->trashed()) <x-status-badge label="Deleted" /> @else @include('financeaccounting::challans.partials.status', ['status' => $challan->status]) @endif
                            </td>
                            <td class="text-end">
                                @unless($challan->trashed())<div class="action-group"><a href="{{ route('challans.show', $challan) }}" class="action-btn" title="View Challan" aria-label="View Challan"><i class="ti ti-eye" aria-hidden="true"></i></a>
                                <a href="{{ route('challans.print', $challan) }}" target="_blank" rel="noopener" class="action-btn" title="Print Challan" aria-label="Print Challan"><i class="ti ti-printer" aria-hidden="true"></i></a>
                                @if ($challan->ledger_amount === null && $challan->status !== 'paid')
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
