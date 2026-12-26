@extends('layouts.app')
@section('title', 'Certificates')
@section('page-title', 'Certificates')

@section('content')
<div class="content">
    <x-page-header title="Certificates" subtitle="Request a certificate and follow its status. Collect the signed copy from the office." />
    @include('partials.alerts')
    @if ($people->isEmpty())
        <div class="alert alert-info">You can request certificates once your registration is confirmed.</div>
    @elseif ($types->isNotEmpty())
        <form method="POST" action="{{ route('student.certificates.store') }}" class="card mb-4">
            @csrf
            <div class="card-header"><h2 class="fs-17 mb-0">Request Certificate</h2></div>
            <div class="card-body"><div class="row g-3">
                <div class="col-md-4"><label class="form-label" for="type_id">Certificate <span class="text-danger">*</span></label><select id="type_id" name="type_id" class="form-select @error('type_id') is-invalid @enderror" required><option value="">Select Certificate</option>@foreach ($types as $type)<option value="{{ $type->id }}" @selected((int) old('type_id') === $type->id)>{{ $type->name }}</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label" for="registration_id">Program <span class="text-danger">*</span></label><select id="registration_id" name="registration_id" class="form-select" required>@foreach ($people as $id => $person)<option value="{{ $id }}" @selected((int) old('registration_id') === $id)>{{ $person->program?->program }} — {{ $person->program?->session }}</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label" for="purpose">Purpose <span class="text-danger">*</span></label><input id="purpose" name="purpose" maxlength="255" value="{{ old('purpose') }}" class="form-control" placeholder="For example, scholarship application" required></div>
            </div></div>
            <div class="card-footer text-end"><button type="submit" class="btn btn-primary">Send Request</button></div>
        </form>
    @endif
    <x-directory-table title="My Certificates" :records="$certificates" record-label="certificate">
        <thead><tr><th scope="col">Certificate</th><th scope="col">Purpose</th><th scope="col">Requested On</th><th scope="col">Status</th><th scope="col">Details</th></tr></thead>
        <tbody>
        @forelse ($certificates as $certificate)
            <tr><td class="fw-bold">{{ $certificate->title ?? $certificate->type->name }}</td><td>{{ $certificate->purpose ?? '—' }}</td><td>{{ format_date($certificate->created_at) }}</td><td><x-status-badge :active="$certificate->badge()" :label="$certificate::STATUSES[$certificate->status]" /></td><td>{{ $certificate->status === 'issued' ? $certificate->number.', issued '.format_date($certificate->issued_on) : ($certificate->reason ?? 'With the Office') }}</td></tr>
        @empty
            <x-directory-empty columns="5" title="No Certificates Yet" icon="ti-certificate-off" />
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection
