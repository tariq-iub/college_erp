@extends('layouts.app')
@section('title', 'SMS and WhatsApp Alerts')
@section('page-title', 'SMS and WhatsApp Alerts')

@section('content')
@php($kinds = \Modules\Alerts\Models\AlertTemplate::KINDS)
<div class="content">
    <x-page-header title="SMS and WhatsApp Alerts" subtitle="Messages go out only when you send them.">
        <x-slot:actions>@foreach ($kinds as $kind => $label)<a href="{{ route('alerts.messages.create', $kind) }}" class="btn {{ $loop->first ? 'btn-primary' : 'btn-outline-primary' }}"><i class="ti ti-plus me-2" aria-hidden="true"></i>{{ $label }}</a>@endforeach</x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <x-directory-table title="Alert Directory" :records="$batches" record-label="alert">
        <x-slot:tools><form method="GET" class="d-flex gap-2"><label for="kind" class="visually-hidden">Alert</label><select id="kind" name="kind" class="form-select w-auto"><option value="">All Alerts</option>@foreach ($kinds as $kind => $label)<option value="{{ $kind }}" @selected(($filters['kind'] ?? '') === $kind)>{{ $label }}</option>@endforeach</select><button type="submit" class="btn btn-outline-primary">Filter</button></form></x-slot:tools>
        <thead><tr><th scope="col">Alert</th><th scope="col">Channel</th><th scope="col">Messages</th><th scope="col">Accepted</th><th scope="col">Not Sent Yet</th><th scope="col">Problems</th><th scope="col" class="text-end">Created</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($batches as $batch)
            <tr>
                <td><span class="fw-bold">{{ $batch->title }}</span><span class="d-block small text-muted">by {{ $batch->creator?->name ?? 'a former user' }}</span></td><td>{{ $batch::CHANNELS[$batch->channel] }}</td><td>{{ $batch->messages_count }}</td><td>{{ $batch->sent_count }}</td><td>{{ $batch->pending_count }}</td><td>{{ $batch->failed_count }}</td>
                <td class="text-end text-nowrap">{{ format_date($batch->created_at) }}<span class="d-block small text-muted">{{ format_time($batch->created_at) }}</span></td>
                <td class="text-end"><div class="action-group"><a href="{{ route('alerts.messages.show', $batch) }}" class="action-btn" title="Open Alert" aria-label="Open Alert"><i class="ti ti-eye" aria-hidden="true"></i></a></div></td>
            </tr>
        @empty
            <x-directory-empty columns="8" title="No Alerts Yet" icon="ti-message-off" />
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection
