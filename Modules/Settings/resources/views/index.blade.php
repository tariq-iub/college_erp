@extends('layouts.app')
@section('title', 'Settings')
@section('page-title', 'Settings')
@section('content')
<div class="content">
    <x-page-header title="Settings" subtitle="Manage institution details and application preferences." />
    @include('partials.alerts')
    <ul class="nav nav-tabs mb-4" role="tablist">
        @foreach(['institution' => 'Institution', 'email' => 'Email Settings', 'system' => 'System & Display', 'letter' => 'Letter Format'] as $key => $label)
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
                </div></div>
                @includeWhen($geofenceReady, 'settings::partials.geofence')
                <div class="card-footer d-flex justify-content-end"><button class="btn btn-primary" type="submit">Save Institution</button></div></div>
            </form>
        </div>
        <div class="tab-pane fade {{ $tab === 'email' ? 'show active' : '' }}" id="email-pane" role="tabpanel" aria-labelledby="email-tab">
            <form method="POST" action="{{ route('admin.settings.email') }}">@csrf @method('PUT')
                <div class="card"><div class="card-header"><h5 class="mb-0">Email Settings</h5></div><div class="card-body"><div class="row g-3">
                    <div class="col-md-4"><label for="mail_mailer" class="form-label">Mailer</label><select id="mail_mailer" name="mail_mailer" class="form-select erp-select2" required>@foreach(['smtp' => 'SMTP', 'sendmail' => 'Sendmail', 'log' => 'Log'] as $value => $label)<option value="{{ $value }}" @selected(old('mail_mailer', setting('mail_mailer', config('mail.default'))) === $value)>{{ $label }}</option>@endforeach</select>@error('mail_mailer')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div class="col-md-5"><label for="mail_host" class="form-label">Mail Host</label><input id="mail_host" name="mail_host" class="form-control @error('mail_host') is-invalid @enderror" value="{{ old('mail_host', setting('mail_host', config('mail.mailers.smtp.host'))) }}" placeholder="mail.example.com">@error('mail_host')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-3"><label for="mail_port" class="form-label">Mail Port</label><input type="number" min="1" max="65535" id="mail_port" name="mail_port" class="form-control @error('mail_port') is-invalid @enderror" value="{{ old('mail_port', setting('mail_port', config('mail.mailers.smtp.port'))) }}">@error('mail_port')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-4"><label for="mail_encryption" class="form-label">Encryption</label><select id="mail_encryption" name="mail_encryption" class="form-select erp-select2"><option value="none" @selected(old('mail_encryption', setting('mail_encryption', 'tls')) === 'none')>None</option><option value="tls" @selected(old('mail_encryption', setting('mail_encryption', 'tls')) === 'tls')>TLS</option><option value="ssl" @selected(old('mail_encryption', setting('mail_encryption', 'tls')) === 'ssl')>SSL</option></select>@error('mail_encryption')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div class="col-md-4"><label for="mail_username" class="form-label">Username</label><input id="mail_username" name="mail_username" class="form-control @error('mail_username') is-invalid @enderror" value="{{ old('mail_username', setting('mail_username', config('mail.mailers.smtp.username'))) }}" autocomplete="username">@error('mail_username')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-4"><label for="mail_password" class="form-label">Password</label><input type="password" id="mail_password" name="mail_password" class="form-control @error('mail_password') is-invalid @enderror" autocomplete="new-password"><div class="form-text">Leave blank to keep the current password.</div>@error('mail_password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-6"><label for="mail_from_address" class="form-label">From Address <span class="text-danger">*</span></label><input type="email" id="mail_from_address" name="mail_from_address" class="form-control @error('mail_from_address') is-invalid @enderror" value="{{ old('mail_from_address', setting('mail_from_address', config('mail.from.address'))) }}" required>@error('mail_from_address')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-6"><label for="mail_from_name" class="form-label">From Name <span class="text-danger">*</span></label><input id="mail_from_name" name="mail_from_name" class="form-control @error('mail_from_name') is-invalid @enderror" value="{{ old('mail_from_name', setting('mail_from_name', $institution?->name ?: config('mail.from.name'))) }}" required>@error('mail_from_name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                </div></div><div class="card-footer d-flex justify-content-end"><button class="btn btn-primary" type="submit">Save Email Settings</button></div></div>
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
