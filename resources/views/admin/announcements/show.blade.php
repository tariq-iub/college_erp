@extends('layouts.app')

@section('title', 'Announcement Details')
@section('page-title', 'Announcement Details')

@section('content')
    <div class="content">
        <x-page-header title="Announcement Details" :subtitle="$announcement->title">
            <x-slot:actions>
                <a href="{{ route('admin.announcements.index') }}" class="btn btn-outline-secondary">
                    <i class="ti ti-arrow-left me-1" aria-hidden="true"></i>Back to News &amp; Announcements
                </a>
                <a href="{{ route('admin.announcements.edit', $announcement) }}" class="btn btn-primary">
                    <i class="ti ti-edit me-2" aria-hidden="true"></i>Edit Announcement
                </a>
            </x-slot:actions>
        </x-page-header>

        @include('partials.alerts')

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h2 class="fs-17 mb-0">{{ $announcement->title }}</h2>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-light text-dark">{{ $announcement->typeLabel() }}</span>
                            <x-status-badge :active="$announcement->is_active" />
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="small text-secondary mb-3">
                            Published:
                            {{ $announcement->published_at ? $announcement->published_at->format(setting('date_format', 'd-m-Y') . ' ' . setting('time_format', 'H:i')) : 'Immediate' }}
                            @if ($announcement->expires_at)
                                · Expires: {{ $announcement->expires_at->format(setting('date_format', 'd-m-Y') . ' ' . setting('time_format', 'H:i')) }}
                            @endif
                        </p>
                        <div class="mb-0" style="white-space: pre-wrap">{{ $announcement->message }}</div>

                        @php($attachment = $announcement->getFirstMedia('attachments'))
                        @if ($attachment)
                            <div class="mt-4">
                                <h3 class="fs-15 mb-2">Attachment</h3>
                                @include('partials.announcement-attachment', ['attachment' => $attachment])
                            </div>
                        @endif
                    </div>
                    <div class="card-footer d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.announcements.edit', $announcement) }}" class="btn btn-primary">
                            <i class="ti ti-edit me-2" aria-hidden="true"></i>Edit Announcement
                        </a>
                        <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}" data-confirm-delete="Delete this announcement? Students will no longer see it.">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="ti ti-trash me-2" aria-hidden="true"></i>Delete Announcement
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h2 class="fs-17 mb-0">Audience Targeting</h2>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="text-muted d-block">Target Audience</label>
                            <h6 class="mb-0">{{ $announcement->audienceLabel() }}</h6>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted d-block">Session</label>
                            <h6 class="mb-0">{{ $announcement->session?->name ?? 'All Sessions' }}</h6>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted d-block">Program</label>
                            <h6 class="mb-0">{{ $announcement->program?->title ?? 'All Programs' }}</h6>
                        </div>
                        @if ($announcement->target_type === 'students')
                            <div>
                                <label class="text-muted d-block">Specific Students ({{ $announcement->students->count() }})</label>
                                @forelse ($announcement->students as $student)
                                    <div class="small border-bottom py-1">{{ trim($student->first_name . ' ' . $student->last_name) }} <span class="text-secondary">— {{ $student->cnic }}</span></div>
                                @empty
                                    <span class="text-secondary">—</span>
                                @endforelse
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="fs-17 mb-0">Schedule &amp; Audit</h2>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="text-muted d-block">Published Date</label>
                            <h6 class="mb-0">{{ $announcement->published_at?->format(setting('date_format', 'd-m-Y') . ' ' . setting('time_format', 'H:i')) ?? 'Immediate' }}</h6>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted d-block">Expiry Date</label>
                            <h6 class="mb-0">{{ $announcement->expires_at?->format(setting('date_format', 'd-m-Y') . ' ' . setting('time_format', 'H:i')) ?? 'No Expiry' }}</h6>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted d-block">Created By</label>
                            <h6 class="mb-0">{{ $announcement->creator?->name ?? '—' }}</h6>
                        </div>
                        <div>
                            <label class="text-muted d-block">Created At</label>
                            <h6 class="mb-0">{{ $announcement->created_at?->format(setting('date_format', 'd-m-Y') . ' ' . setting('time_format', 'H:i')) ?? '—' }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @include('partials.announcement-attachment-modal')
    </div>
@endsection
