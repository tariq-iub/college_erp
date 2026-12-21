{{-- Ticket attachment section on detail pages. Expects $ticket. --}}
@php
    $attachment = $ticket->getFirstMedia('attachments');
@endphp

@if ($attachment)
    <div class="mt-4">
        <h3 class="fs-15 mb-2">Attachment / Supporting Document</h3>
        @include('partials.ticket-attachment', ['attachment' => $attachment])
    </div>
@endif
