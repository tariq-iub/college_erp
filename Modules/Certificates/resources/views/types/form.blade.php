@extends('layouts.app')
@section('title', $type->exists ? 'Edit Certificate Type' : 'Add Certificate Type')
@section('page-title', 'Certificate Types')

@section('content')
<div class="content">
    <x-page-header :title="$type->exists ? 'Edit Certificate Type' : 'Add Certificate Type'" subtitle="Changes do not affect certificates that are already issued.">
        <x-slot:actions><a href="{{ route('certificates.types.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Certificate Types</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <form method="POST" action="{{ $type->exists ? route('certificates.types.update', $type) : route('certificates.types.store') }}" class="card">
        @csrf @if ($type->exists) @method('PUT') @endif
        <div class="card-header"><h2 class="fs-17 mb-0">Certificate Type</h2></div>
        <div class="card-body">
            <div class="mb-3"><label class="form-label" for="name">Name <span class="text-danger">*</span></label><input id="name" name="name" maxlength="100" value="{{ old('name', $type->name) }}" class="form-control @error('name') is-invalid @enderror" required><div class="form-text">Printed as the heading of the certificate.</div></div>
            <div class="mb-3"><label class="form-label" for="body">Wording <span class="text-danger">*</span></label><textarea id="body" name="body" rows="7" maxlength="5000" class="form-control @error('body') is-invalid @enderror" required>{{ old('body', $type->body) }}</textarea>
                <div class="form-text">These placeholders are replaced with the student's details:</div>
                <div class="row small mt-1">@foreach ($placeholders as $key => $label)<div class="col-md-4"><code>{{ Str::wrap($key, '{'.'{', '}'.'}') }}</code> {{ $label }}</div>@endforeach</div></div>
            @foreach (['needs_completion' => 'Student Must Have Completed the Program', 'needs_fee_clearance' => 'Student Must Have No Overdue Fees', 'needs_full_clearance' => 'Student Must Have Full Clearance: All Fees Paid and Every Department Cleared', 'student_can_request' => 'Students Can Request It in the Portal', 'is_active' => 'Active'] as $flag => $label)
                <div class="form-check mb-2"><input type="checkbox" class="form-check-input" id="{{ $flag }}" name="{{ $flag }}" value="1" @checked(session()->hasOldInput() ? old($flag) : $type->$flag)><label class="form-check-label text-body" for="{{ $flag }}">{{ $label }}</label></div>
            @endforeach
        </div>
        <div class="card-footer text-end"><button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-2" aria-hidden="true"></i>Save Certificate Type</button></div>
    </form>
</div>
@endsection
