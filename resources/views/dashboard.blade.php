@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Administration Dashboard')

@section('content')
<div class="content">
    <x-page-header title="Administration Dashboard" subtitle="A current overview of accounts, authorization resources, and security activity." />

    @include('partials.alerts')

    @php
        $activeShare = $stats['users'] > 0 ? min(100, (int) round($stats['active_users'] / $stats['users'] * 100)) : 0;
    @endphp

    <section class="dashboard-hero" aria-labelledby="account-overview">
        <div>
            <h2 id="account-overview">Account Access</h2>
            <p>Review who can sign in and monitor recent access activity.</p>
        </div>
        <div class="dashboard-coverage">
            @if ($stats['users'] > 0)
                <div class="d-flex justify-content-between gap-2 mb-2">
                    <span>Active Accounts</span>
                    <strong>{{ $activeShare }}%</strong>
                </div>
                <div class="progress" role="progressbar" aria-label="Share of registered accounts active" aria-valuenow="{{ $activeShare }}" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar" style="width: {{ $activeShare }}%"></div>
                </div>
                <p class="small mt-2">{{ number_format($stats['active_users']) }} of {{ number_format($stats['users']) }} registered accounts</p>
            @else
                <p>No registered accounts to summarize.</p>
            @endif
        </div>
    </section>

    <dl class="dashboard-metrics">
        @foreach ([
            ['Users', $stats['users'], 'ti-users', 'blue'],
            ['Active users', $stats['active_users'], 'ti-user-check', 'mint'],
            ['Roles', $stats['roles'], 'ti-user-shield', 'violet'],
            ['Menus', $stats['menus'], 'ti-menu-2', 'cyan'],
            ['Denied requests · 24h', $stats['unauthorized'], 'ti-shield-exclamation', 'coral'],
        ] as [$label, $value, $icon, $tone])
            <div class="dashboard-metric dashboard-metric--{{ $tone }}">
                <dt class="dashboard-metric-label">
                    <span class="dashboard-metric-icon" aria-hidden="true"><i class="ti {{ $icon }}"></i></span>
                    <span class="d-block mt-2">{{ $label }}</span>
                </dt>
                <dd class="dashboard-metric-value mb-0">{{ number_format($value) }}</dd>
            </div>
        @endforeach
    </dl>

    <x-directory-table title="Recent Activity" description="The latest audited changes across the platform.">
        <x-slot:tools>
            @if (auth()->user()->canAccessRoute('admin.activity-logs.index'))
                <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-sm btn-outline-primary">View All Activity</a>
            @endif
        </x-slot:tools>
        <thead>
                    <tr>
                        <th scope="col">When</th>
                        <th scope="col">Event</th>
                        <th scope="col">Description</th>
                        <th scope="col">Action By</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($activities as $activity)
                        <tr>
                            <td>
                                <span class="d-block text-nowrap">{{ $activity->created_at?->format(setting('date_format', 'd-m-Y').', '.setting('time_format', 'H:i')) }}</span>
                                <span class="text-secondary small">{{ $activity->created_at?->diffForHumans() }}</span>
                            </td>
                            <td><span class="role-chip">{{ $activity->event ?: 'event' }}</span></td>
                            <td>{{ $activity->description }}</td>
                            <td>{{ $activity->causer?->name ?? 'System' }}</td>
                        </tr>
                    @empty
            <x-directory-empty columns="4" title="No Activity Found" icon="ti-activity-heartbeat">No activity has been recorded yet.</x-directory-empty>
        @endforelse
                    </tbody>
    </x-directory-table>
</div>
@endsection
