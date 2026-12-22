@extends('layouts.app')

@section('title', 'News & Announcements')
@section('page-title', 'News & Announcements')

@section('content')
    <div class="content">
        <x-page-header title="News &amp; Announcements" subtitle="Browse news, announcements, notices, and results shared with you." />

        @include('partials.alerts')

        <div class="card filter-card mb-4">
            <div class="card-header">
                <h2 class="fs-17 mb-1">Filter Announcements</h2>
                <p class="text-secondary small mb-0">Narrow the list by keyword or category.</p>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('student.announcements.index') }}" class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label for="search" class="form-label">Search</label>
                        <input id="search" type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Search title or message">
                    </div>
                    <div class="col-md-4">
                        <label for="type" class="form-label">Type</label>
                        <select id="type" name="type" class="form-select">
                            <option value="">All Types</option>
                            @foreach (\App\Models\Announcement::TYPES as $value => $label)
                                <option value="{{ $value }}" @selected($type === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2 justify-content-md-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-search me-1" aria-hidden="true"></i>Filter
                        </button>
                        <a href="{{ route('student.announcements.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <x-directory-table title="Announcement Listing" :records="$announcements" record-label="announcement">
            <thead class="table-light">
                <tr>
                    <th scope="col">Title</th>
                    <th scope="col">Type</th>
                    <th scope="col">Attachment</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Published</th>
                    <th scope="col" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($announcements as $announcement)
                    @php
                        $attachment = $announcement->getFirstMedia('attachments');
                        $extension = $attachment ? strtolower(pathinfo($attachment->file_name, PATHINFO_EXTENSION)) : '';
                        $isPdf = $extension === 'pdf';
                        $isRead = $announcement->isReadBy(auth()->user()->student->id);
                    @endphp
                    <tr>
                        <td class="@if (! $isRead) fw-semibold @endif">
                            <a href="{{ route('student.announcements.show', $announcement) }}" class="text-decoration-none">{{ $announcement->title }}</a>
                        </td>
                        <td><span class="badge bg-light text-dark">{{ $announcement->typeLabel() }}</span></td>
                        <td>
                            @if ($attachment)
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        data-announcement-attachment-url="{{ $attachment->url }}"
                                        data-announcement-attachment-type="{{ $isPdf ? 'pdf' : 'image' }}"
                                        title="View Attachment"
                                        aria-label="View Attachment for {{ $announcement->title }}">
                                    <i class="ti {{ $isPdf ? 'ti-file-type-pdf' : 'ti-photo' }} me-1" aria-hidden="true"></i>View Attachment
                                </button>
                            @else
                                <span class="text-secondary">-</span>
                            @endif
                        </td>
                        <td>
                            @if ($isRead)
                                <span class="badge bg-success-subtle text-success">Read</span>
                            @else
                                <span class="badge bg-warning text-dark">Unread</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            @php($displayDate = $announcement->published_at ?? $announcement->created_at)
                            @if ($displayDate)
                                <span class="d-block">{{ $displayDate->format(setting('date_format', 'd-m-Y')) }}</span>
                                <span class="small text-secondary"><i class="ti ti-clock me-1" aria-hidden="true"></i>{{ $displayDate->format(setting('time_format', 'H:i')) }}</span>
                            @else
                                <span class="text-secondary">—</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="action-group">
                                <a class="action-btn" href="{{ route('student.announcements.show', $announcement) }}" title="View Announcement" aria-label="View Announcement">
                                    <i class="ti ti-eye" aria-hidden="true"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <x-directory-empty columns="6" title="No Announcements Found" icon="ti-megaphone">
                        Adjust the filters or check back later for new updates.
                    </x-directory-empty>
                @endforelse
            </tbody>
        </x-directory-table>

        @include('partials.announcement-attachment-modal')
    </div>
@endsection
