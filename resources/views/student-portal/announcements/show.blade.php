@extends('layouts.app')

@section('title', 'Announcement Details')
@section('page-title', 'Announcement Details')

@section('content')
    <div class="content">
        <x-page-header title="Announcement Details" :subtitle="$announcement->title">
            <x-slot:actions>
                <a href="{{ route('student.announcements.index') }}" class="btn btn-outline-secondary">
                    <i class="ti ti-arrow-left me-1" aria-hidden="true"></i>Back to News &amp; Announcements
                </a>
            </x-slot:actions>
        </x-page-header>

        @include('partials.alerts')

        @php
            $isRead = $announcement->reads->isNotEmpty();
            $attachment = $announcement->getFirstMedia('attachments');
            $displayDate = $announcement->published_at ?? $announcement->created_at;
        @endphp

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h2 class="fs-17 mb-0">{{ $announcement->title }}</h2>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-light text-dark">{{ $announcement->typeLabel() }}</span>
                    <span id="announcement-read-status" class="badge {{ $isRead ? 'bg-success-subtle text-success' : 'bg-warning text-dark' }}">{{ $isRead ? 'Read' : 'Unread' }}</span>
                </div>
            </div>
            <div class="card-body">
                <p class="small text-secondary mb-3">
                    <i class="ti ti-calendar me-1" aria-hidden="true"></i>{{ $displayDate?->format(setting('date_format', 'd-m-Y') . ' ' . setting('time_format', 'H:i')) ?? '—' }}
                </p>
                <div class="mb-0" style="white-space: pre-wrap">{{ $announcement->message }}</div>

                @if ($attachment)
                    <div class="mt-4">
                        <h3 class="fs-15 mb-2">Attachment</h3>
                        @include('partials.announcement-attachment', ['attachment' => $attachment])
                    </div>
                @endif
            </div>
            <div class="card-footer d-flex flex-wrap gap-2 align-items-center">
                <form method="POST" action="{{ route('student.announcements.read', $announcement) }}" id="announcement-read-form" @if ($isRead) class="d-none" @endif>
                    @csrf
                    <button type="submit" class="btn btn-primary" id="announcement-read-button">
                        <i class="ti ti-check me-2" aria-hidden="true"></i>Mark as Read
                    </button>
                </form>
                <a href="{{ route('student.announcements.index') }}" class="btn btn-outline-secondary">Back to News &amp; Announcements</a>
            </div>
        </div>

        @include('partials.announcement-attachment-modal')
    </div>
@endsection

@push('js')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('announcement-read-form');
    if (!form) return;
    const button = document.getElementById('announcement-read-button');
    const statusBadge = document.getElementById('announcement-read-status');
    const token = document.querySelector('meta[name="csrf-token"]')?.content;

    const markRead = async () => {
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            if (!response.ok) return;
            const data = await response.json();
            form.classList.add('d-none');
            if (statusBadge) {
                statusBadge.textContent = 'Read';
                statusBadge.className = 'badge bg-success-subtle text-success';
            }
            const sidebarBadge = document.getElementById('student-announcements-badge');
            if (sidebarBadge && typeof data.unread_count === 'number') {
                sidebarBadge.textContent = data.unread_count;
                sidebarBadge.classList.toggle('d-none', data.unread_count <= 0);
            }
        } catch (error) {
            // Keep the Mark as Read button available for a manual retry.
        }
    };

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        if (button?.disabled) return;
        if (button) button.disabled = true;
        markRead().finally(() => {
            if (button && !form.classList.contains('d-none')) button.disabled = false;
        });
    });

    if (!form.classList.contains('d-none')) {
        markRead();
    }
});
</script>
@endpush
