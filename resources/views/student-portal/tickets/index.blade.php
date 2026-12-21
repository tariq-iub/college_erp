@extends('layouts.app')
@section('title', 'Support Tickets')

@section('content')
<div class="content">
    <x-page-header title="Support Tickets">
        <x-slot:actions>
            <a class="btn btn-primary" href="{{ route('student.tickets.create') }}">
                <i class="ti ti-plus me-1" aria-hidden="true"></i>New Ticket
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')
    @include('student-portal.partials.filters', ['statuses' => ['open' => 'Open', 'in_progress' => 'In Progress', 'resolved' => 'Resolved', 'closed' => 'Closed']])

    <x-directory-table title="Ticket Directory" :records="$tickets" record-label="ticket">
        <thead class="table-light">
            <tr>
                <th scope="col">Ticket #</th>
                <th scope="col">Subject</th>
                <th scope="col">Category</th>
                <th scope="col">Priority</th>
                <th scope="col">Attachment</th>
                <th scope="col">Status</th>
                <th scope="col" class="text-end">Created</th>
                <th scope="col" class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tickets as $ticket)
                @php
                    $attachment = $ticket->getFirstMedia('attachments');
                    $extension = $attachment ? strtolower(pathinfo($attachment->file_name, PATHINFO_EXTENSION)) : '';
                    $isPdf = $extension === 'pdf';
                @endphp
                <tr>
                    <td>{{ $ticket->ticket_number }}</td>
                    <td>{{ $ticket->subject }}</td>
                    <td>{{ $ticket->category }}</td>
                    <td>{{ ucfirst($ticket->priority) }}</td>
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
                        <x-status-badge :active="in_array($ticket->status, ['open', 'in_progress'])" :label="Str::headline($ticket->status)" />
                    </td>
                    <td class="text-end text-nowrap">
                        <span class="d-block">{{ $ticket->created_at?->format(setting('date_format', 'd-m-Y')) ?? '—' }}</span>
                        <span class="small text-secondary">{{ $ticket->created_at?->format(setting('time_format', 'H:i')) }}</span>
                    </td>
                    <td class="text-end">
                        <div class="action-group">
                            <a class="action-btn" href="{{ route('student.tickets.show', $ticket) }}" title="View Ticket" aria-label="View Ticket">
                                <i class="ti ti-eye" aria-hidden="true"></i>
                            </a>
                        </div>
                    </td>
                </tr>
            @empty
                <x-directory-empty columns="8" title="No Tickets Found" />
            @endforelse
        </tbody>
    </x-directory-table>

    @include('partials.ticket-attachment-modal')
</div>
@endsection
