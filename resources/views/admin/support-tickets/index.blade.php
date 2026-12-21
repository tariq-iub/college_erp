@extends('layouts.app')

@section('title', 'Support Tickets')
@section('page-title', 'Support Tickets')

@section('content')
    <div class="content">
        <x-page-header title="Support Tickets" subtitle="Review student support tickets and their attachments." />

        @include('partials.alerts')

        <x-directory-table title="Support Ticket Directory" :records="$tickets" record-label="ticket">
            <x-slot:tools>
                <x-directory-search :action="route('admin.support-tickets.index')" placeholder="Search ticket number, subject, or student">
                    <select name="status" class="form-select w-auto" aria-label="Filter by Status">
                        <option value="">All Statuses</option>
                        @foreach(['open' => 'Open', 'in_progress' => 'In Progress', 'resolved' => 'Resolved', 'closed' => 'Closed'] as $value => $label)
                            <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </x-directory-search>
            </x-slot:tools>
            <thead class="table-light">
                <tr>
                    <th scope="col">Ticket #</th>
                    <th scope="col">Student</th>
                    <th scope="col">Subject</th>
                    <th scope="col">Attachment</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Created</th>
                    <th scope="col" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tickets as $ticket)
                    @php
                        $attachment = $ticket->getFirstMedia('attachments');
                        $extension = $attachment ? strtolower(pathinfo($attachment->file_name, PATHINFO_EXTENSION)) : '';
                        $isPdf = $extension === 'pdf';
                    @endphp
                    <tr>
                        <td class="fw-semibold">
                            <a href="{{ route('admin.support-tickets.show', $ticket) }}" class="text-decoration-none">{{ $ticket->ticket_number }}</a>
                        </td>
                        <td>
                            {{ $ticket->student ? trim($ticket->student->first_name . ' ' . $ticket->student->last_name) : '—' }}
                            @if ($ticket->student?->cnic)
                                <span class="d-block small text-secondary">{{ $ticket->student->cnic }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.support-tickets.show', $ticket) }}" class="text-decoration-none">{{ $ticket->subject }}</a>
                            <span class="d-block small text-secondary">{{ $ticket->category }} · {{ ucfirst($ticket->priority) }}</span>
                        </td>
                        <td>
                            @if ($attachment)
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        data-ticket-attachment-url="{{ $attachment->url }}"
                                        data-ticket-attachment-type="{{ $isPdf ? 'pdf' : 'image' }}"
                                        title="View Attachment"
                                        aria-label="View Attachment for {{ $ticket->ticket_number }}">
                                    <i class="ti {{ $isPdf ? 'ti-file-type-pdf' : 'ti-photo' }} me-1" aria-hidden="true"></i>View Attachment
                                </button>
                            @else
                                <span class="text-secondary">-</span>
                            @endif
                        </td>
                        <td>
                            <x-status-badge :active="in_array($ticket->status, ['open', 'in_progress'], true)" :label="Str::headline($ticket->status)" />
                        </td>
                        <td class="text-end text-nowrap">
                            @if ($ticket->created_at)
                                <span class="d-block">{{ $ticket->created_at->format(setting('date_format', 'd-m-Y')) }}</span>
                                <span class="small text-secondary"><i class="ti ti-clock me-1" aria-hidden="true"></i>{{ $ticket->created_at->format(setting('time_format', 'H:i')) }}</span>
                            @else
                                <span class="text-secondary">—</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="action-group">
                                <a href="{{ route('admin.support-tickets.show', $ticket) }}" class="action-btn" title="View Ticket" aria-label="View Ticket">
                                    <i class="ti ti-eye" aria-hidden="true"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <x-directory-empty columns="7" title="No Support Tickets Found" icon="ti-list-search">
                        Adjust the filters to broaden your search.
                    </x-directory-empty>
                @endforelse
            </tbody>
        </x-directory-table>

        @include('partials.ticket-attachment-modal')
    </div>
@endsection
