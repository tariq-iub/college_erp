@extends('layouts.app')
@section('title', 'Student Registration')
@section('page-title', 'Student Registration')
@section('content')
<div class="content">
<x-page-header title="Student Registration" :show-deleted="true"><x-slot:actions><a class="btn btn-primary" href="{{ route('registrations.create') }}"><i class="ti ti-plus me-2" aria-hidden="true"></i>Register Student</a></x-slot:actions></x-page-header>
@include('partials.alerts')
<x-directory-table title="Registration List" :records="$registrations" record-label="registration">
<x-slot:tools><x-directory-search :action="route('registrations.index')" placeholder="Search registrations" /></x-slot:tools>
<thead><tr><th scope="col">Student</th><th scope="col">Program</th><th scope="col">College Roll Number</th><th scope="col">Registration Number</th><th scope="col">Roll Number</th><th scope="col">Registration Date</th><th scope="col">Status</th><th scope="col" class="text-end">Created</th><th scope="col" class="text-end">Actions</th></tr></thead>
<tbody>@forelse($registrations as $registration)<tr @class(['table-light' => $registration->trashed()])>
<td>{{ trim(($registration->student?->first_name ?? '').' '.($registration->student?->last_name ?? '')) }}</td><td>{{ $registration->sessionProgram?->program?->title ?? '—' }}<div class="small text-muted">{{ $registration->sessionProgram?->academicSession?->name }}</div></td><td>{{ $registration->college_roll_number }}</td><td>{{ $registration->registration_no ?: '—' }}</td><td>{{ $registration->roll_no ?: '—' }}</td><td>{{ $registration->enrollment_date?->format(setting('date_format', 'd-m-Y')) }}</td><td>@if($registration->trashed())<x-status-badge label="Deleted" />@else<x-status-badge :active="$registration->status === 'active' ? true : null" :label="\Illuminate\Support\Str::headline($registration->status)" />@endif</td>
<td class="text-end text-nowrap">@if($registration->created_at)<span class="d-block">{{ $registration->created_at->format(setting('date_format', 'd-m-Y')) }}</span><span class="text-secondary small"><i class="ti ti-clock me-1" aria-hidden="true"></i>{{ $registration->created_at->format(setting('time_format', 'H:i')) }}</span>@else — @endif</td>
<td><div class="action-group">@if($registration->trashed())<form method="POST" action="{{ route('registrations.restore', $registration->id) }}" data-confirm-restore="Restore this registration?">@csrf<button class="action-btn action-success" title="Restore Registration" aria-label="Restore Registration"><i class="ti ti-restore"></i></button></form>@else
<a href="{{ route('registrations.show', $registration) }}" class="action-btn" title="View Registration" aria-label="View Registration"><i class="ti ti-eye"></i></a><a href="{{ route('registrations.edit', $registration) }}" class="action-btn" title="Edit Registration" aria-label="Edit Registration"><i class="ti ti-edit"></i></a><form method="POST" action="{{ route('registrations.destroy', $registration) }}" data-confirm-delete="Delete this registration?">@csrf @method('DELETE')<button class="action-btn action-danger" title="Delete Registration" aria-label="Delete Registration"><i class="ti ti-trash"></i></button></form>@endif</div></td></tr>
@empty<x-directory-empty columns="9" title="No Registrations Found" icon="ti-users-off" />@endforelse</tbody></x-directory-table></div>
@endsection
