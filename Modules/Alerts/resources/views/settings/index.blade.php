@extends('layouts.app')
@section('title', 'Alert Settings')
@section('page-title', 'Alert Settings')

@section('content')
@php($field = fn (string $name) => old($name, $settings->$name))
<div class="content">
    <x-page-header title="Alert Settings" subtitle="The messaging provider and the wording of each alert." />
    @include('partials.alerts')
    <form method="POST" action="{{ route('alerts.settings.update') }}" class="card mb-4" autocomplete="off">
        @csrf @method('PUT')
        <div class="card-header"><h2 class="fs-17 mb-1">Provider</h2><p class="small text-muted mb-0">You need your own account with the provider, which charges for each message. Passwords are stored encrypted and are never shown again.</p></div>
        <div class="card-body"><div class="row g-3">
            <div class="col-md-6"><label class="form-label" for="sms_driver">SMS</label><select id="sms_driver" name="sms_driver" class="form-select">@foreach ($settings::SMS_DRIVERS as $value => $label)<option value="{{ $value }}" @selected($field('sms_driver') === $value)>{{ $label }}</option>@endforeach</select></div>
            <div class="col-md-6"><label class="form-label" for="whatsapp_driver">WhatsApp</label><select id="whatsapp_driver" name="whatsapp_driver" class="form-select">@foreach ($settings::WHATSAPP_DRIVERS as $value => $label)<option value="{{ $value }}" @selected($field('whatsapp_driver') === $value)>{{ $label }}</option>@endforeach</select></div>
            <div class="col-12"><h3 class="fs-15 mb-0 mt-2">Twilio</h3></div>
            <div class="col-md-6"><label class="form-label" for="twilio_sid">Account SID</label><input id="twilio_sid" name="twilio_sid" maxlength="34" value="{{ $field('twilio_sid') }}" class="form-control @error('twilio_sid') is-invalid @enderror"></div>
            <div class="col-md-6"><label class="form-label" for="twilio_token">Auth Token</label><input type="password" id="twilio_token" name="twilio_token" maxlength="200" class="form-control" autocomplete="new-password" placeholder="{{ $settings->twilio_token ? 'Saved. Leave empty to keep it.' : '' }}"></div>
            <div class="col-md-6"><label class="form-label" for="twilio_sms_from">SMS Sender</label><input id="twilio_sms_from" name="twilio_sms_from" maxlength="40" value="{{ $field('twilio_sms_from') }}" class="form-control @error('twilio_sms_from') is-invalid @enderror"><div class="form-text">A Twilio number, a sender name, or a messaging service ID.</div></div>
            <div class="col-md-6"><label class="form-label" for="twilio_whatsapp_from">WhatsApp Sender</label><input id="twilio_whatsapp_from" name="twilio_whatsapp_from" maxlength="16" value="{{ $field('twilio_whatsapp_from') }}" class="form-control @error('twilio_whatsapp_from') is-invalid @enderror" placeholder="+14155238886"></div>
            <div class="col-12"><h3 class="fs-15 mb-0 mt-2">Other SMS Company</h3><p class="small text-muted mb-0">For a company that accepts messages as a web form (HTTP POST). Its manual gives these details. Numbers are sent like 923001234567.</p></div>
            <div class="col-md-6"><label class="form-label" for="http_url">Web Address</label><input type="url" id="http_url" name="http_url" maxlength="255" value="{{ $field('http_url') }}" class="form-control @error('http_url') is-invalid @enderror" placeholder="https://"></div>
            <div class="col-md-3"><label class="form-label" for="http_number_field">Number Field Name</label><input id="http_number_field" name="http_number_field" maxlength="50" value="{{ $field('http_number_field') }}" class="form-control @error('http_number_field') is-invalid @enderror"></div>
            <div class="col-md-3"><label class="form-label" for="http_message_field">Message Field Name</label><input id="http_message_field" name="http_message_field" maxlength="50" value="{{ $field('http_message_field') }}" class="form-control @error('http_message_field') is-invalid @enderror"></div>
            <div class="col-md-6"><label class="form-label" for="http_parameters">Other Fields</label><textarea id="http_parameters" name="http_parameters" rows="3" maxlength="2000" class="form-control" placeholder="{{ $settings->http_parameters ? 'Saved. Leave empty to keep them.' : 'username=...' }}"></textarea><div class="form-text">One per line as name=value, such as the account name, password, and sender name.</div></div>
            <div class="col-md-6"><label class="form-label" for="http_success_text">Text in a Successful Answer</label><input id="http_success_text" name="http_success_text" maxlength="100" value="{{ $field('http_success_text') }}" class="form-control"><div class="form-text">If this text is missing from the answer, the message counts as failed. Leave empty to rely on the answer code.</div></div>
        </div></div>
        <div class="card-footer text-end"><button type="submit" class="btn btn-primary">Save Settings</button></div>
    </form>
    @if ($errors->template->any())<div class="alert alert-danger">{{ $errors->template->first() }}</div>@endif
    @foreach ($templates as $template)
        <form method="POST" action="{{ route('alerts.settings.template', $template) }}" class="card mb-4">
            @csrf @method('PUT')
            <div class="card-header"><h2 class="fs-17 mb-1">{{ $template::KINDS[$template->kind] }} Wording</h2><p class="small text-muted mb-0">Available: {{ collect($template->allowed())->map(fn ($name) => Str::wrap($name, '{'.'{', '}'.'}'))->join(' ') }}</p></div>
            <div class="card-body"><div class="row g-3">
                <div class="col-md-8"><label class="form-label" for="body-{{ $template->id }}">Message</label><textarea id="body-{{ $template->id }}" name="body" rows="3" maxlength="1000" class="form-control" required>{{ $template->body }}</textarea></div>
                <div class="col-md-4"><label class="form-label" for="whatsapp-{{ $template->id }}">WhatsApp Template ID</label><input id="whatsapp-{{ $template->id }}" name="whatsapp_template" maxlength="34" value="{{ $template->whatsapp_template }}" class="form-control"><div class="form-text">WhatsApp sends only wording it has approved. Use the same text there, with the placeholders numbered 1, 2, 3 in the same order.</div></div>
            </div></div>
            <div class="card-footer text-end"><button type="submit" class="btn btn-primary">Save Wording</button></div>
        </form>
    @endforeach
</div>
@endsection
