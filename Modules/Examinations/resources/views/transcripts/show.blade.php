@extends('layouts.app')
@section('title', 'Transcript')
@section('page-title', 'Transcripts')

@section('content')
<div class="content">
    <x-page-header :title="$transcript->student?->name ?? 'Student'" :subtitle="collect([$transcript->registration->college_roll_number, $transcript->program?->program, $transcript->program?->session, $transcript->program?->university])->filter()->join(' · ')">
        <x-slot:actions>
            @if ($transcript->published_on)<a href="{{ route('examinations.transcripts.print', $transcript->registration->id) }}" target="_blank" class="btn btn-outline-primary"><i class="ti ti-printer me-2" aria-hidden="true"></i>Print</a>@endif
            <a href="{{ route('examinations.transcripts.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Transcripts</a>
        </x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    @include('examinations::partials.transcript', ['download' => route('examinations.transcripts.pdf', $transcript->registration->id)])
</div>
@endsection
