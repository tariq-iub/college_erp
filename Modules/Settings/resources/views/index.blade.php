@extends('layouts.app')
@section('title', 'Settings')
@section('page-title', 'Settings')
@section('content')
<div class="content">
    <x-page-header title="Settings" subtitle="Manage institution details and application preferences." />
    @include('partials.alerts')
    <ul class="nav nav-tabs mb-4" role="tablist">
        @foreach(['institution' => 'Institution', 'general' => 'General', 'system' => 'System & Display', 'letter' => 'Letter Format'] as $key => $label)
            <li class="nav-item" role="presentation"><button class="nav-link {{ $tab === $key ? 'active' : '' }}" id="{{ $key }}-tab" data-bs-toggle="tab" data-bs-target="#{{ $key }}-pane" type="button" role="tab" aria-controls="{{ $key }}-pane" aria-selected="{{ $tab === $key ? 'true' : 'false' }}" data-settings-tab="{{ $key }}">{{ $label }}</button></li>
        @endforeach
    </ul>
    <div class="tab-content">
        <div class="tab-pane fade {{ $tab === 'institution' ? 'show active' : '' }}" id="institution-pane" role="tabpanel" aria-labelledby="institution-tab">
            <form method="POST" action="{{ route('admin.settings.institution') }}" enctype="multipart/form-data">@csrf @method('PUT')
                <div class="card"><div class="card-header"><h5 class="mb-0">Institution Profile</h5></div><div class="card-body"><div class="row g-4">
                    <div class="col-lg-8"><div class="row g-3">
                        @foreach(['name' => 'Institution Name', 'email' => 'Email Address', 'phone' => 'Phone Number', 'website' => 'Website'] as $field => $label)
                            <div class="{{ $field === 'name' ? 'col-12' : 'col-md-6' }}"><label for="institution-{{ $field }}" class="form-label">{{ $label }}@if($field === 'name') <span class="text-danger">*</span>@endif</label><input id="institution-{{ $field }}" name="{{ $field }}" type="{{ $field === 'email' ? 'email' : ($field === 'phone' ? 'tel' : ($field === 'website' ? 'url' : 'text')) }}" class="form-control @error($field) is-invalid @enderror" value="{{ old($field, $institution?->$field) }}" @if($field === 'phone') data-mask="phone" maxlength="12" inputmode="numeric" placeholder="0300-1234567" @endif @required($field === 'name')>@error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        @endforeach
                        <div class="col-12"><label for="institution-address" class="form-label">Address</label><textarea id="institution-address" name="address" rows="3" class="form-control @error('address') is-invalid @enderror">{{ old('address', $institution?->address) }}</textarea>@error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    </div></div>
                    <div class="col-lg-4"><div class="border rounded bg-light p-3 h-100"><h6>Institution Logo</h6>
                        @php($logoUrl = $institution?->getFirstMediaUrl('logo') ?: '')
                        <div class="text-center bg-white border rounded p-3 mb-3"><img id="institution-logo-preview" @if($logoUrl) src="{{ $logoUrl }}" @endif alt="Institution Logo Preview" class="img-fluid {{ $logoUrl ? '' : 'd-none' }}" width="140" style="max-height: 150px; object-fit: contain;"><div id="institution-logo-placeholder" class="text-muted {{ $logoUrl ? 'd-none' : '' }}"><i class="ti ti-photo fs-1" aria-hidden="true"></i><div>No logo uploaded.</div></div></div>
                        <label for="institution-logo" class="form-label">Choose Logo</label><input type="file" id="institution-logo" name="logo" accept="image/png,image/jpeg,image/webp,image/svg+xml" class="form-control @error('logo') is-invalid @enderror" aria-describedby="institution-logo-help"><div class="form-text" id="institution-logo-help">PNG, JPG, WebP or a safe SVG, up to 2 MB.</div>@error('logo')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        @if($logoUrl)<div class="form-check mt-3"><input type="checkbox" name="remove_logo" value="1" class="form-check-input" id="institution-remove-logo"><label class="form-check-label" for="institution-remove-logo">Remove Logo</label></div>@endif
                    </div></div>
                </div></div><div class="card-footer d-flex justify-content-end"><button class="btn btn-primary" type="submit">Save Institution</button></div></div>
            </form>
        </div>
        <div class="tab-pane fade {{ $tab === 'general' ? 'show active' : '' }}" id="general-pane" role="tabpanel" aria-labelledby="general-tab">
            <form method="POST" action="{{ route('admin.settings.general') }}" enctype="multipart/form-data">@csrf @method('PUT')
                <div class="card"><div class="card-header"><h5 class="mb-0">General Settings</h5></div><div class="card-body"><div class="row g-3">
                    @foreach(['business_name' => 'Business Name', 'tagline' => 'Tagline', 'contact_phone' => 'Contact Phone Number', 'contact_email' => 'Contact Email'] as $field => $label)
                        <div class="col-md-6"><label for="{{ $field }}" class="form-label">{{ $label }}</label><input id="{{ $field }}" name="{{ $field }}" type="{{ $field === 'contact_email' ? 'email' : ($field === 'contact_phone' ? 'tel' : 'text') }}" value="{{ old($field, setting($field)) }}" class="form-control @error($field) is-invalid @enderror" @if($field === 'contact_phone') data-mask="phone" maxlength="12" inputmode="numeric" placeholder="0300-1234567" @endif>@error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    @endforeach
                    <div class="col-md-6"><label for="mail_password" class="form-label">Mail Password</label><input type="password" id="mail_password" name="mail_password" class="form-control @error('mail_password') is-invalid @enderror" autocomplete="new-password"><div class="form-text">Leave blank to retain the stored password.</div>@error('mail_password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-12"><label for="general-address" class="form-label">Address</label><textarea id="general-address" name="address" class="form-control @error('address') is-invalid @enderror">{{ old('address', setting('address')) }}</textarea>@error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                </div></div><div class="card-footer d-flex justify-content-end"><button class="btn btn-primary" type="submit">Save General Settings</button></div></div>
            </form>
        </div>
        <div class="tab-pane fade {{ $tab === 'system' ? 'show active' : '' }}" id="system-pane" role="tabpanel" aria-labelledby="system-tab">
            <form method="POST" action="{{ route('admin.settings.system') }}">@csrf @method('PUT')
                <div class="card"><div class="card-header"><h5 class="mb-0">System &amp; Display</h5></div><div class="card-body"><div class="row g-3">
                    <div class="col-md-6"><label for="currency_symbol" class="form-label">Currency Symbol / Code</label><input id="currency_symbol" name="currency_symbol" class="form-control @error('currency_symbol') is-invalid @enderror" value="{{ old('currency_symbol', setting('currency_symbol', 'PKR')) }}" required>@error('currency_symbol')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    @foreach(['currency_position' => ['Currency Position', ['left' => 'Left', 'right' => 'Right'], 'left'], 'date_format' => ['Date Format', ['d-m-Y' => '31-12-2026', 'd/m/Y' => '31/12/2026', 'Y-m-d' => '2026-12-31', 'd M Y' => '31 Dec 2026'], 'd-m-Y'], 'time_format' => ['Time Format', ['H:i' => '14:30', 'h:i A' => '02:30 PM'], 'H:i']] as $field => [$label, $options, $default])
                        <div class="col-md-6"><label for="{{ $field }}" class="form-label">{{ $label }}</label><select id="{{ $field }}" name="{{ $field }}" class="form-select erp-select2 @error($field) is-invalid @enderror" required>@foreach($options as $value => $name)<option value="{{ $value }}" @selected(old($field, setting($field, $default)) === $value)>{{ $name }}</option>@endforeach</select>@error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    @endforeach
                    <div class="col-md-6"><label for="rows_per_page" class="form-label">Rows Per Page</label><input type="number" id="rows_per_page" name="rows_per_page" min="1" max="100" class="form-control @error('rows_per_page') is-invalid @enderror" value="{{ old('rows_per_page', setting('rows_per_page', 15)) }}" required>@error('rows_per_page')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-12"><label for="footer_text" class="form-label">Page Footer Text</label><input id="footer_text" name="footer_text" maxlength="255" class="form-control @error('footer_text') is-invalid @enderror" value="{{ old('footer_text', setting('footer_text', 'Developed by Vision Technologies')) }}">@error('footer_text')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                </div></div><div class="card-footer d-flex justify-content-end"><button class="btn btn-primary" type="submit">Save Display Settings</button></div></div>
            </form>
        </div>
        @include('settings::letter-format')
    </div>
</div>
@endsection
@push('css')<link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">@endpush
@push('scripts')
<script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}"></script>
<script>document.addEventListener('DOMContentLoaded', () => { $('select.erp-select2').select2({width: '100%', selectionCssClass: 'form-select erp-select2-selection', dropdownCssClass: 'erp-select2-dropdown'}); document.querySelectorAll('[data-settings-tab]').forEach(tab => tab.addEventListener('shown.bs.tab', () => { const url = new URL(location.href); url.searchParams.set('tab', tab.dataset.settingsTab); history.replaceState(null, '', url); })); const input = document.getElementById('institution-logo'), preview = document.getElementById('institution-logo-preview'), placeholder = document.getElementById('institution-logo-placeholder'), remove = document.getElementById('institution-remove-logo'), saved = preview.getAttribute('src'); let temporary; function updatePreview() { if (temporary) URL.revokeObjectURL(temporary); temporary = input.files[0] ? URL.createObjectURL(input.files[0]) : null; const url = remove?.checked ? null : (temporary || saved); if (url) preview.src = url; else preview.removeAttribute('src'); preview.classList.toggle('d-none', !url); placeholder.classList.toggle('d-none', !!url); } input.addEventListener('change', () => { if (remove && input.files.length) remove.checked = false; updatePreview(); }); remove?.addEventListener('change', () => { if (remove.checked) input.value = ''; updatePreview(); }); });</script>
@endpush
