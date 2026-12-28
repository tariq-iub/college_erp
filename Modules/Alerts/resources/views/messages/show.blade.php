@extends('layouts.app')
@section('title', 'Alert')
@section('page-title', 'SMS and WhatsApp Alerts')

@section('content')
@php($pending = (int) ($counts['pending'] ?? 0))
@php($again = (int) ($counts['failed'] ?? 0) + (int) ($counts['tested'] ?? 0))
@php($next = min($pending, \Modules\Alerts\Services\AlertService::SEND_LIMIT))
<div class="content">
    <x-page-header :title="$batch->title" :subtitle="$batch::CHANNELS[$batch->channel].' to '.($batch->contact === 'student' ? 'students' : 'emergency contacts').', prepared by '.($batch->creator?->name ?? 'a former user')">
        <x-slot:actions><a href="{{ route('alerts.messages.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Alerts</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <section class="card mb-4">
        <div class="card-header"><h2 class="fs-17 mb-0">Summary</h2></div>
        <div class="card-body"><div class="row g-3">@foreach (['Not Sent Yet' => $pending, 'Accepted by Provider' => $counts['sent'] ?? 0, 'Failed' => $counts['failed'] ?? 0, 'Not Known' => ($counts['unknown'] ?? 0) + ($counts['sending'] ?? 0)] + (isset($counts['tested']) ? ['Test Only' => $counts['tested']] : []) as $label => $value)<div class="col-md-2"><small class="text-muted d-block">{{ $label }}</small><span class="fw-bold">{{ $value }}</span></div>@endforeach</div>
            <p class="text-muted mb-0 mt-3">Accepted means that the provider took the message. It does not prove delivery. Messages marked Not Known may have arrived, so they are not sent again.</p></div>
        @if ($pending || $again)
            <div class="card-footer d-flex flex-wrap justify-content-end gap-2">
                @if ($pending === $messages->total())<form method="POST" action="{{ route('alerts.messages.destroy', $batch) }}" data-confirm-delete="Delete these prepared messages? None was sent.">@csrf @method('DELETE')<button type="submit" class="btn btn-outline-danger">Delete</button></form>@endif
                @if ($again)<form method="POST" action="{{ route('alerts.messages.retry', $batch) }}">@csrf<button type="submit" class="btn btn-outline-primary">Prepare Failed and Test Messages Again</button></form>@endif
                @if ($pending)<form method="POST" action="{{ route('alerts.messages.send', $batch) }}" data-confirm-delete="{{ $driver === 'test' ? 'Run a test? Nothing will be sent.' : "Send {$next} messages now? The provider may charge for each one, and they cannot be recalled." }}" data-confirm-title="{{ $driver === 'test' ? 'Test Messages' : 'Send Messages' }}" data-confirm-button="{{ $driver === 'test' ? 'Run Test' : 'Send' }}">@csrf<button type="submit" class="btn btn-primary">{{ $driver === 'test' ? 'Test' : 'Send' }} {{ $next < $pending ? 'Next '.$next : $next }} {{ Str::plural('Message', $next) }}</button></form>@endif
            </div>
        @endif
    </section>
    <x-directory-table title="Messages" :records="$messages" record-label="message">
        <thead><tr><th scope="col">Student</th><th scope="col">Mobile</th><th scope="col">Message</th><th scope="col">Status</th></tr></thead>
        <tbody>@foreach ($messages as $message)<tr><td class="fw-bold">{{ $message->name }}</td><td class="text-nowrap">{{ $message->phone }}</td><td class="text-wrap">{{ $message->body }}</td><td><x-status-badge :active="$message->badge()" :label="$message::STATUSES[$message->status]" /><span class="d-block small text-muted text-wrap">{{ $message->error ?? ($message->sent_at ? format_date($message->sent_at).' '.format_time($message->sent_at) : '') }}</span></td></tr>@endforeach</tbody>
    </x-directory-table>
</div>
@endsection
