@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Administration Dashboard')

@section('content')
<div class="content">
    <x-page-header title="Administration Dashboard" subtitle="A current overview of accounts, authorization resources, and security activity." />

    @include('partials.alerts')

    <div class="row g-3 mb-4">
        @foreach ([
            ['Users', $stats['users'], 'ti-users', 'All registered accounts'],
            ['Active users', $stats['active_users'], 'ti-user-check', 'Accounts allowed to sign in'],
            ['Roles', $stats['roles'], 'ti-user-shield', 'Access profiles'],
            ['Menus', $stats['menus'], 'ti-menu-2', 'Protected navigation resources'],
            ['Unauthorized / 24h', $stats['unauthorized'], 'ti-shield-exclamation', 'Recent denied requests'],
        ] as [$label, $value, $icon, $description])
            <div class="col-sm-6 col-xl">
                <div class="card h-100">
                    <div class="card-body d-flex align-items-start gap-3">
                        <span class="resource-tree-icon" style="width: 48px; height: 48px;">
                            <i class="ti {{ $icon }} fs-22" aria-hidden="true"></i>
                        </span>
                        <div>
                            <span class="text-secondary small d-block">{{ $label }}</span>
                            <strong class="fs-24 d-block text-gray-9 my-1">{{ number_format($value) }}</strong>
                            <span class="text-secondary small">{{ $description }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h2 class="fs-17 mb-1">Recent activity</h2>
                <p class="text-secondary small mb-0">The latest audited changes across the platform.</p>
            </div>
            @if (auth()->user()->canAccessRoute('admin.activity-logs.index'))
                <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-sm btn-outline-primary">View all activity</a>
            @endif
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                    <tr>
                        <th scope="col">When</th>
                        <th scope="col">Event</th>
                        <th scope="col">Description</th>
                        <th scope="col">Action by</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($activities as $activity)
                        <tr>
                            <td>
                                <span class="d-block text-nowrap">{{ $activity->created_at?->format('d M Y, H:i') }}</span>
                                <span class="text-secondary small">{{ $activity->created_at?->diffForHumans() }}</span>
                            </td>
                            <td><span class="role-chip">{{ $activity->event ?: 'event' }}</span></td>
                            <td>{{ $activity->description }}</td>
                            <td>{{ $activity->causer?->name ?? 'System' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">
                                <i class="ti ti-activity-heartbeat" aria-hidden="true"></i>
                                No activity has been recorded yet.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
