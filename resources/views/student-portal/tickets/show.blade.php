@extends('layouts.app')
@section('title', 'Support Ticket')

@section('content')
<div class="content">
    <x-page-header title="Support Ticket" :subtitle="$ticket->ticket_number">
        <x-slot:actions>
            <a class="btn btn-outline-secondary" href="{{ route('student.tickets.index') }}">
                <i class="ti ti-arrow-left me-1" aria-hidden="true"></i>Back to Tickets
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center gap-2">
            <h2 class="fs-17 mb-0">{{ $ticket->subject }}</h2>
            <x-status-badge :active="in_array($ticket->status, ['open', 'in_progress'])" :label="Str::headline($ticket->status)" />
        </div>
        <div class="card-body">
            <p class="small text-secondary">{{ $ticket->category }} · {{ ucfirst($ticket->priority) }} · {{ $ticket->created_at->format(setting('date_format', 'd-m-Y').' '.setting('time_format', 'H:i')) }}</p>
            <p class="mb-0" style="white-space: pre-wrap">{{ $ticket->description }}</p>
            @include('partials.ticket-attachment-detail', ['ticket' => $ticket])
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="fs-17 mb-0">Conversation</h2>
        </div>
        <div class="card-body">
            @include('partials.ticket-conversation', ['ticket' => $ticket, 'viewerIsStudent' => true])
        </div>
        @include('partials.ticket-reply-form', [
            'action' => route('student.tickets.reply', $ticket),
            'closed' => in_array($ticket->status, ['closed', 'resolved']),
        ])
    </div>

    @include('partials.ticket-attachment-modal')
</div>
@endsection
