@extends('layouts.app')

@section('title', 'News & Announcements')
@section('page-title', 'News & Announcements')

@section('content')
    <div class="content">
        <x-page-header title="News & Announcements" subtitle="Publish news, announcements, notices, and results to students by session, program, or individual student.">
            <x-slot:actions>
                <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary">
                    <i class="ti ti-plus me-2" aria-hidden="true"></i>Add Announcement
                </a>
            </x-slot:actions>
        </x-page-header>

        @include('partials.alerts')

        <x-directory-table title="Announcement Directory" :records="$announcements" record-label="announcement">
            <x-slot:tools>
                <x-directory-search :action="route('admin.announcements.index')" placeholder="Search title or message">
                    <select name="type" class="form-select w-auto" aria-label="Filter by Type">
                        <option value="">All Types</option>
                        @foreach (\App\Models\Announcement::TYPES as $value => $label)
                            <option value="{{ $value }}" @selected($type === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <select name="status" class="form-select w-auto" aria-label="Filter by Status">
                        <option value="">All Statuses</option>
                        <option value="active" @selected($status === 'active')>Active</option>
                        <option value="inactive" @selected($status === 'inactive')>Inactive</option>
                    </select>
                </x-directory-search>
            </x-slot:tools>
            <thead class="table-light">
                <tr>
                    <th scope="col">Title</th>
                    <th scope="col">Type</th>
                    <th scope="col">Target Audience</th>
                    <th scope="col">Attachment</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Published</th>
                    <th scope="col" class="text-end">Created</th>
                    <th scope="col" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($announcements as $announcement)
                    @php
                        $attachment = $announcement->getFirstMedia('attachments');
                        $extension = $attachment ? strtolower(pathinfo($attachment->file_name, PATHINFO_EXTENSION)) : '';
                        $isPdf = $extension === 'pdf';
                    @endphp
                    <tr>
                        <td class="fw-semibold">
                            <a href="{{ route('admin.announcements.show', $announcement) }}" class="text-decoration-none">{{ $announcement->title }}</a>
                        </td>
                        <td><span class="badge bg-light text-dark">{{ $announcement->typeLabel() }}</span></td>
                        <td>{{ $announcement->audienceLabel() }}</td>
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
                            <x-status-badge :active="$announcement->is_active" />
                        </td>
                        <td class="text-end text-nowrap">
                            @if ($announcement->published_at)
                                <span class="d-block">{{ $announcement->published_at->format(setting('date_format', 'd-m-Y')) }}</span>
                                <span class="small text-secondary"><i class="ti ti-clock me-1" aria-hidden="true"></i>{{ $announcement->published_at->format(setting('time_format', 'H:i')) }}</span>
                            @else
                                <span class="text-secondary">Immediate</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            @if ($announcement->created_at)
                                <span class="d-block">{{ $announcement->created_at->format(setting('date_format', 'd-m-Y')) }}</span>
                                <span class="small text-secondary"><i class="ti ti-clock me-1" aria-hidden="true"></i>{{ $announcement->created_at->format(setting('time_format', 'H:i')) }}</span>
                            @else
                                <span class="text-secondary">—</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="action-group">
                                <a href="{{ route('admin.announcements.show', $announcement) }}" class="action-btn" title="View Announcement" aria-label="View Announcement">
                                    <i class="ti ti-eye" aria-hidden="true"></i>
                                </a>
                                <a href="{{ route('admin.announcements.edit', $announcement) }}" class="action-btn" title="Edit Announcement" aria-label="Edit Announcement">
                                    <i class="ti ti-edit" aria-hidden="true"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}" data-confirm-delete="Delete this announcement? Students will no longer see it.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn action-danger" title="Delete Announcement" aria-label="Delete Announcement">
                                        <i class="ti ti-trash" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <x-directory-empty columns="8" title="No Announcements Found" icon="ti-megaphone">
                        Adjust the filters or add a new announcement.
                    </x-directory-empty>
                @endforelse
            </tbody>
        </x-directory-table>

        @include('partials.announcement-attachment-modal')
    </div>
@endsection
