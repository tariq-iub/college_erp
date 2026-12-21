{{-- Chronological conversation thread. Expects $ticket and optional $viewerIsStudent (bool). --}}
@php
    $viewerIsStudent = $viewerIsStudent ?? false;
@endphp

@forelse ($ticket->replies as $reply)
    @php
        $isStudentReply = $reply->user?->hasRole('student') ?? false;
        $alignRight = $viewerIsStudent ? ! $isStudentReply : $isStudentReply;
    @endphp
    <div @class(['d-flex mb-3', 'justify-content-end' => $alignRight])>
        <div class="border rounded p-3 @if($alignRight) bg-primary-subtle @else bg-light @endif" style="max-width: 85%;">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <strong>{{ $reply->user?->name ?? 'User' }}</strong>
                <span @class(['badge', 'bg-info-subtle text-info' => $isStudentReply, 'bg-secondary-subtle text-secondary' => ! $isStudentReply])>
                    {{ $isStudentReply ? 'Student' : 'Admin / Staff' }}
                </span>
                <span class="small text-secondary">{{ $reply->created_at->format(setting('date_format', 'd-m-Y') . ' ' . setting('time_format', 'H:i')) }}</span>
            </div>
            <p class="mb-0" style="white-space: pre-wrap">{{ $reply->message }}</p>
            @if ($replyAttachment = $reply->getFirstMedia('attachments'))
                <div class="mt-2">
                    @include('partials.ticket-attachment', ['attachment' => $replyAttachment])
                </div>
            @endif
        </div>
    </div>
@empty
    <p class="text-secondary mb-0">No replies yet.</p>
@endforelse
