@extends('layouts.app')
@section('title', 'Issue Certificate')
@section('page-title', 'Certificates')

@section('content')
<div class="content">
    <x-page-header title="Issue Certificate" subtitle="The wording is filled in from the student's record.">
        <x-slot:actions><a href="{{ route('certificates.issued.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Certificates</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    @include('certificates::person')
    <form method="POST" action="{{ route('certificates.issued.store', $person->registration->id) }}" class="card">
        @csrf
        <div class="card-header"><h2 class="fs-17 mb-0">Certificate</h2></div>
        <div class="card-body">
            <fieldset class="mb-3"><legend class="form-label fs-6">Type <span class="text-danger">*</span></legend>
                @foreach ($types as $type)<div class="form-check mb-2"><input type="radio" class="form-check-input" id="type-{{ $type->id }}" name="type_id" value="{{ $type->id }}" @checked((int) old('type_id') === $type->id) @disabled($problems[$type->id]) required><label class="form-check-label text-body" for="type-{{ $type->id }}">{{ $type->name }}</label>@if ($problems[$type->id])<div class="small text-danger">{{ implode(' ', $problems[$type->id]) }}</div>@endif</div>@endforeach
            </fieldset>
            <label class="form-label" for="purpose">Purpose</label><input id="purpose" name="purpose" maxlength="255" value="{{ old('purpose') }}" class="form-control" placeholder="For example, passport application">
        </div>
        <div class="card-footer text-end"><button type="submit" class="btn btn-primary">Issue Certificate</button></div>
    </form>
</div>
@endsection
