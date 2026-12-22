@extends('layouts.app')

@section('title', 'Edit Announcement')
@section('page-title', 'Edit Announcement')

@section('content')
    <div class="content">
        <x-page-header title="Edit Announcement" :subtitle="'Update ' . $announcement->title . '.'">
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
