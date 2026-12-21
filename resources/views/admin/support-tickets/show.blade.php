@extends('layouts.app')

@section('title', 'Support Ticket Details')
@section('page-title', 'Support Ticket Details')

@section('content')
    <div class="content">
        <x-page-header title="Support Ticket Details" :subtitle="$ticket->ticket_number">
            <x-slot:actions>
                <a href="{{ route('admin.support-tickets.index') }}" class="btn btn-outline-secondary">
                    <i class="ti ti-arrow-left me-1" aria-hidden="true"></i>Back to Support Tickets
                </a>
            </x-slot:actions>
        </x-page-header>

        @include('partials.alerts')

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center gap-2">
                        <h2 class="fs-17 mb-0">{{ $ticket->subject }}</h2>
                        <x-status-badge :active="in_array($ticket->status, ['open', 'in_progress'], true)" :label="Str::headline($ticket->status)" />
                    </div>
                    <div class="card-body">
                        <dl class="detail-meta mb-3">
                            <div class="detail-meta-item">
                                <dt>Ticket Number</dt>
                                <dd>{{ $ticket->ticket_number }}</dd>
                            </div>
                            <div class="detail-meta-item">
                                <dt>Category</dt>
                                <dd>{{ $ticket->category }}</dd>
                            </div>
                            <div class="detail-meta-item">
                                <dt>Priority</dt>
                                <dd>{{ ucfirst($ticket->priority) }}</dd>
                            </div>
                            <div class="detail-meta-item">
                                <dt>Created</dt>
                                <dd>{{ $ticket->created_at?->format(setting('date_format', 'd-m-Y') . ', ' . setting('time_format', 'H:i')) ?? '—' }}</dd>
                            </div>
                        </dl>
                        <h3 class="fs-15 mb-2">Original Message</h3>
                        <p class="mb-0" style="white-space: pre-wrap">{{ $ticket->description }}</p>
                        @include('partials.ticket-attachment-detail', ['ticket' => $ticket])
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="fs-17 mb-0">Conversation</h2>
                    </div>
                    <div class="card-body">
                        @include('partials.ticket-conversation', ['ticket' => $ticket, 'viewerIsStudent' => false])
                    </div>
                    @include('partials.ticket-reply-form', [
                        'action' => route('admin.support-tickets.reply', $ticket),
                        'closed' => false,
                        'statusOptions' => ['open' => 'Open', 'in_progress' => 'In Progress', 'closed' => 'Closed'],
                        'currentStatus' => $ticket->status,
                    ])
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h2 class="fs-17 mb-0">Student Information</h2>
                    </div>
                    <div class="card-body">
                        <dl class="detail-meta mb-0">
                            <div class="detail-meta-item">
                                <dt>Student Name</dt>
                                <dd>{{ $ticket->student ? trim($ticket->student->first_name . ' ' . $ticket->student->last_name) : '—' }}</dd>
                            </div>
                            <div class="detail-meta-item">
                                <dt>Father Name</dt>
                                <dd>{{ $ticket->student?->father_name ?: '—' }}</dd>
                            </div>
                            <div class="detail-meta-item">
                                <dt>CNIC</dt>
                                <dd>{{ $ticket->student?->cnic ?: '—' }}</dd>
                            </div>
                            <div class="detail-meta-item">
                                <dt>Contact Number</dt>
                                <dd>{{ $ticket->student?->contact_no ?: '—' }}</dd>
                            </div>
                            <div class="detail-meta-item">
                                <dt>Email Address</dt>
                                <dd>{{ $ticket->student?->email ?: $ticket->user?->email ?: '—' }}</dd>
                            </div>
                            <div class="detail-meta-item">
                                <dt>Submitted By</dt>
                                <dd>{{ $ticket->user?->name ?? '—' }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        @include('partials.ticket-attachment-modal')
    </div>
@endsection
