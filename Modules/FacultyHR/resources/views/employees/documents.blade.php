@extends('layouts.app')

@section('title', 'Employee Documents')
@section('page-title', 'Employee Documents')

@section('content')
<div class="content">
    <x-page-header title="Employee Documents" :subtitle="$employee->name">
        <x-slot:actions><a href="{{ route('facultyhr.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Employees</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')

    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-4 align-items-center">
                <div class="col-lg-8 d-flex align-items-center gap-3">
                    @if ($employee->photo_url)
                        <img src="{{ $employee->photo_url }}" alt="" class="rounded-circle border flex-shrink-0" style="width: 64px; height: 64px; object-fit: cover;">
                    @else
                        <span class="rounded-circle bg-light text-secondary border d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 64px; height: 64px;"><i class="ti ti-user fs-24" aria-hidden="true"></i></span>
                    @endif
                    <div>
                        <h2 class="fs-17 mb-1">{{ $employee->name }}</h2>
                        <p class="text-secondary mb-1">{{ collect([$employee->designation?->title ?? 'Unassigned', $employee->department])->filter()->join(' · ') }}</p>
                        <p class="text-secondary small mb-0">Employee ID: <span class="fw-semibold">{{ $employee->employee_code }}</span> <span aria-hidden="true">·</span> CNIC: <span class="fw-semibold text-nowrap">{{ $employee->cnic ?: '—' }}</span></p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="d-flex justify-content-between mb-2"><span class="fw-semibold">Documents Uploaded</span><span>{{ $uploaded }} of {{ $required }}</span></div>
                    <div class="progress" role="progressbar" aria-label="Documents Uploaded" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar" style="width: {{ $progress }}%"></div></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        @forelse ($types as $type)
            @php($document = $documents->get($type->id))
            <div class="col-md-6 col-xl-4"><div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center gap-2"><h3 class="fs-17 mb-0">{{ $type->title }}</h3>@if($document)<span class="badge bg-success">Uploaded</span>@elseif($type->is_active)<span class="badge bg-warning text-dark">Required to Upload</span>@endif</div>
                <div class="card-body d-flex flex-column gap-3">
                    @if ($document)
                        @php($url = route('facultyhr.documents.show', [$employee, $document]))
                        @if ($document->isImage())
                            <a href="{{ $url }}" data-fancybox="employee-docs" data-type="image" data-caption="{{ e($type->title) }}" class="d-block text-center bg-light rounded p-2" aria-label="Preview {{ $type->title }}"><img src="{{ $url }}" alt="{{ $type->title }}" class="img-fluid rounded" style="max-height: 220px; object-fit: contain;"></a>
                        @else
                            <a href="{{ $url }}" data-fancybox="employee-docs" data-type="iframe" data-caption="{{ e($type->title) }}" class="d-flex align-items-center gap-3 p-3 bg-light rounded" aria-label="Preview {{ $type->title }}"><i class="ti ti-file-type-pdf fs-1 text-danger" aria-hidden="true"></i><span class="text-break">{{ $document->original_name }}</span></a>
                        @endif
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <small class="text-muted">Updated {{ format_date($document->updated_at) }}, {{ format_time($document->updated_at) }}</small>
                            <div class="action-group">
                                <a href="{{ route('facultyhr.documents.show', [$employee, $document, 'download' => 1]) }}" class="action-btn" title="Download Document" aria-label="Download {{ $type->title }}"><i class="ti ti-download" aria-hidden="true"></i></a>
                                <form method="POST" action="{{ route('facultyhr.documents.destroy', [$employee, $document]) }}" data-confirm-delete="The uploaded file will be permanently deleted. This action cannot be undone." data-confirm-title="Permanently Delete Document?" data-confirm-button="Delete Permanently">@csrf @method('DELETE')<button type="submit" class="action-btn action-danger" title="Delete Document" aria-label="Delete {{ $type->title }}"><i class="ti ti-trash" aria-hidden="true"></i></button></form>
                            </div>
                        </div>
                    @else
                        <div class="text-center bg-light rounded p-4 text-muted"><i class="ti ti-file-upload fs-1" aria-hidden="true"></i><p class="mb-0">No document uploaded yet.</p></div>
                    @endif
                    @if ($type->is_active)
                        <form method="POST" action="{{ route('facultyhr.documents.store', [$employee, $type->id]) }}" enctype="multipart/form-data" class="mt-auto">@csrf
                            <label for="document-{{ $type->id }}" class="form-label">{{ $document ? 'Replace Document' : 'Upload Document' }}</label>
                            <input id="document-{{ $type->id }}" type="file" name="document" class="form-control" accept=".jpg,.jpeg,.png,.webp,.pdf" aria-describedby="document-help-{{ $type->id }}" required>
                            <div id="document-help-{{ $type->id }}" class="form-text">JPG, PNG, WebP or PDF; maximum 5 MB.</div>
                            <div class="d-flex justify-content-end mt-3"><button type="submit" class="btn btn-outline-primary"><i class="ti ti-upload me-2" aria-hidden="true"></i>{{ $document ? 'Replace Document' : 'Upload Document' }}</button></div>
                        </form>
                    @else
                        <span class="text-muted small">This document type is inactive.</span>
                    @endif
                </div>
            </div></div>
        @empty
            <div class="col-12"><div class="card"><div class="card-body text-center text-muted">No active document types are available.</div></div></div>
        @endforelse
    </div>
</div>
@endsection

@push('css')<link rel="stylesheet" href="{{ asset('assets/plugins/fancyapps-ui/fancybox.css') }}">@endpush
@push('scripts')
    <script src="{{ asset('assets/plugins/fancyapps-ui/fancybox.umd.js') }}"></script>
    <script>document.addEventListener('DOMContentLoaded', () => { if (window.Fancybox) Fancybox.bind('[data-fancybox]', {}); });</script>
@endpush
