@extends('layouts.app')

@section('title', 'Edit Admission Inquiry')
@section('page-title', 'Edit Admission Inquiry')

@section('content')
    <div class="content">
        <x-page-header title="Edit Admission Inquiry" :subtitle="'Update inquiry details for ' . $admissionInquiry->student_name . '.'">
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
