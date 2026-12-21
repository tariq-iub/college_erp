@extends('layouts.app')
@section('title', 'Student Documents')
@section('page-title', 'Student Documents')
@section('content')
<div class="content">
    <x-page-header title="Student Documents" :subtitle="trim($student->first_name.' '.$student->last_name)"><x-slot:actions><a href="{{ route('students.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Students</a></x-slot:actions></x-page-header>
    @include('partials.alerts')
    <div class="card mb-4"><div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3"><div><h4 class="mb-1">Document Checklist</h4><p class="text-muted mb-0">Upload clear images or PDF files for each document.</p></div><span class="badge bg-primary">{{ $documents->count() }} Uploaded</span></div></div>
    <div class="row g-4">
        @forelse($types as $type)
            @php($document = $documents->get($type->id))
            <div class="col-md-6 col-xl-4"><div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center gap-2"><h5 class="mb-0">{{ $type->title }}</h5>@if($document)<span class="badge bg-success">Uploaded</span>@else<span class="badge bg-warning text-dark">Required to Upload</span>@endif</div>
                <div class="card-body d-flex flex-column gap-3">
                    @if($document)
                        @if(str_starts_with($document->mime_type, 'image/'))<a href="{{ route('students.documents.show', [$student, $document]) }}" target="_blank" rel="noopener noreferrer" class="d-block text-center bg-light rounded p-2"><img src="{{ route('students.documents.show', [$student, $document]) }}" alt="{{ $type->title }}" class="img-fluid rounded" style="max-height: 220px; object-fit: contain;"></a>
                        @else<a href="{{ route('students.documents.show', [$student, $document]) }}" target="_blank" rel="noopener noreferrer" class="d-flex align-items-center gap-3 p-3 bg-light rounded"><i class="ti ti-file-type-pdf fs-1 text-danger" aria-hidden="true"></i><span class="text-break">{{ $document->original_name }}</span></a>@endif
                        <small class="text-muted">Updated {{ $document->updated_at?->format(setting('date_format', 'd-m-Y').', '.setting('time_format', 'H:i')) }}</small>
                    @else<div class="text-center bg-light rounded p-4 text-muted"><i class="ti ti-file-upload fs-1" aria-hidden="true"></i><p class="mb-0">No document uploaded yet.</p></div>@endif
                    @if($type->is_active && ! $type->trashed())
                    <form method="POST" action="{{ route('students.documents.store', [$student, $type]) }}" enctype="multipart/form-data" class="mt-auto">@csrf
                        <label for="document-{{ $type->id }}" class="form-label">{{ $document ? 'Replace Document' : 'Upload Document' }}</label>
                        <input id="document-{{ $type->id }}" type="file" name="document" class="form-control" accept=".jpg,.jpeg,.png,.webp,.pdf" required>
                        <div class="form-text">JPG, PNG, WebP or PDF; maximum 5 MB.</div>
                        <div class="d-flex justify-content-end mt-3"><button type="submit" class="btn btn-outline-primary"><i class="ti ti-upload me-2" aria-hidden="true"></i>{{ $document ? 'Replace Document' : 'Upload Document' }}</button></div>
                    </form>
                    @else<span class="text-muted small">This document type is inactive.</span>@endif
                </div>
            </div></div>
        @empty<div class="col-12"><div class="card"><div class="card-body text-center text-muted">No active document types are available.</div></div></div>@endforelse
    </div>
</div>
@endsection
