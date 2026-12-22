@extends('layouts.app')

@section('title', 'Add Announcement')
@section('page-title', 'Add Announcement')

@section('content')
    <div class="content">
        <x-page-header title="Add Announcement" subtitle="Create a news item or announcement and choose who should receive it.">
            <x-slot:actions>
                <a href="{{ route('admin.announcements.index') }}" class="btn btn-outline-secondary">
                    <i class="ti ti-arrow-left me-1" aria-hidden="true"></i>Back to News &amp; Announcements
                </a>
            </x-slot:actions>
        </x-page-header>

        @include('partials.alerts')
        @include('admin.announcements.partials.form')
        @include('partials.announcement-attachment-modal')
    </div>
@endsection
