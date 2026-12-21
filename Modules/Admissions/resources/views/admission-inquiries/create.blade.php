@extends('layouts.app')

@section('title', 'Add Admission Inquiry')
@section('page-title', 'Add Admission Inquiry')

@section('content')
    <div class="content">
        <x-page-header title="Add Admission Inquiry" subtitle="Record a prospective student's details and interested programs.">
            <x-slot:actions>
                <a href="{{ route('admission-inquiries.index') }}" class="btn btn-outline-secondary">
                    <i class="ti ti-arrow-left me-1" aria-hidden="true"></i>Back to Admission Inquiries
                </a>
            </x-slot:actions>
        </x-page-header>

        @include('partials.alerts')
        @include('admissions::admission-inquiries.partials.form')
    </div>
@endsection
