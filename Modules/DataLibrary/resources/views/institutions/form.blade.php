@extends('layouts.app')
@php($editing = $institution->exists)
@section('title', $editing ? 'Edit Institution' : 'Create Institution')
@section('page-title', $editing ? 'Edit Institution' : 'Create Institution')
@section('content')
<div class="content">
    <x-page-header :title="$editing ? 'Edit Institution' : 'Create Institution'"
        subtitle="Maintain the institution's identity and contact details.">
        <x-slot:actions><a href="{{ route('institutions.index') }}" class="btn btn-outline-secondary">Back</a>
        </x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <form method="POST" enctype="multipart/form-data"
        action="{{ $editing ? route('institutions.update', $institution) : route('institutions.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="card" style="max-width: 900px">
            <div class="card-body">
                <div class="row g-3">
                    @foreach (['code' => 'Code', 'name' => 'Name', 'email' => 'Email', 'phone' => 'Phone'] as $field =>
                    $label)
                    <div class="col-md-6">
                        <label for="{{ $field }}"
                            class="form-label">{{ $label }}@if (in_array($field, ['code', 'name'])) <span class="text-danger">*</span>@endif</label>
                        <input id="{{ $field }}" name="{{ $field }}" type="{{ $field === 'email' ? 'email' : ($field === 'phone' ? 'tel' : 'text') }}" @if($field === 'phone') data-mask="phone" maxlength="12" inputmode="numeric" placeholder="0300-1234567" @endif
                            class="form-control @error($field) is-invalid @enderror"
                            value="{{ old($field, $institution->$field) }}" @required(in_array($field, ['code', 'name'
                            ]))>
                        @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    @endforeach
                    <div class="col-md-6">
                        <label for="website" class="form-label">Website</label>
                        <input id="website" name="website" type="url"
                            class="form-control @error('website') is-invalid @enderror"
                            value="{{ old('website', $institution->website) }}" placeholder="https://example.edu">
                        @error('website')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="logo" class="form-label">Institution Logo <span
                                class="text-secondary fw-normal">(Optional)</span></label>
                        <input id="logo" name="logo" type="file" accept="image/jpeg,image/png,image/webp"
                            class="form-control @error('logo') is-invalid @enderror" aria-describedby="logo-help">
                        @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div id="logo-help" class="form-text">JPG, PNG or WebP, up to 2 MB. Selecting a new logo
                            replaces the current one.</div>
                        @php($logoUrl = $editing ? $institution->getFirstMediaUrl() : '')
                        <div id="logo-preview-wrap" class="mt-3 {{ $logoUrl ? '' : 'd-none' }}">
                            <strong class="d-block mb-2" id="logo-preview-title">Current Logo</strong>
                            <img id="logo-preview" @if($logoUrl) src="{{ $logoUrl }}" @endif
                                alt="Institution logo preview" class="img-thumbnail"
                                style="max-width: 220px; max-height: 160px; object-fit: contain;">
                        </div>
                    </div>
                    <div class="col-12"><label for="address" class="form-label">Address</label><textarea id="address"
                            name="address"
                            class="form-control @error('address') is-invalid @enderror">{{ old('address', $institution->address) }}</textarea>@error('address')
                        <div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6"><label for="is_active" class="form-label">Status <span class="text-danger">*</span></label><select
                            id="is_active" name="is_active" class="form-select @error('is_active') is-invalid @enderror"
                            required>
                            <option value="1" @selected((string) old('is_active', $institution->exists ? (int)
                                $institution->is_active : 1) === '1')>Active</option>
                            <option value="0" @selected((string) old('is_active', $institution->exists ? (int)
                                $institution->is_active : 1) === '0')>Inactive</option>
                        </select>@error('is_active')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                </div>
            </div>
            <div class="card-footer d-flex flex-wrap justify-content-end gap-2"><a
                    href="{{ route('institutions.index') }}" class="btn btn-outline-secondary">Cancel</a><button
                    type="submit"
                    class="btn btn-primary">{{ $editing ? 'Save Changes' : 'Create Institution' }}</button></div>
        </div>
    </form>
</div>
@endsection
@push('scripts')
<script>
(() => {
    const input = document.getElementById('logo');
    const image = document.getElementById('logo-preview');
    const wrapper = document.getElementById('logo-preview-wrap');
    const title = document.getElementById('logo-preview-title');
    const saved = image.getAttribute('src');
    let previewUrl;
    input.addEventListener('change', () => {
        if (previewUrl) URL.revokeObjectURL(previewUrl);
        previewUrl = input.files[0] ? URL.createObjectURL(input.files[0]) : null;
        if (previewUrl || saved) image.src = previewUrl || saved;
        else image.removeAttribute('src');
        wrapper.classList.toggle('d-none', !previewUrl && !saved);
        title.textContent = previewUrl ? 'New Logo Preview' : 'Current Logo';
    });
})();
</script>
@endpush
