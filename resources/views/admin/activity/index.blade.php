@extends('layouts.app')

@section('title', 'User Activities')
@section('page-title', 'User Activities')

@section('content')
<div class="content">
    <x-page-header title="User Activities" subtitle="Monitor account actions, security events, and audited model changes." />

    @include('partials.alerts')

    <div class="card filter-card mb-4">
        <div class="card-header">
            <h2 class="fs-17 mb-1">Filter Activity</h2>
            <p class="text-secondary small mb-0">Narrow the audit trail by user, event, model, date, or IP address.</p>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="row g-3 align-items-end">
                <div class="col-md-6 col-xl-3">
                    <label for="user_id" class="form-label">User</label>
                    <select id="user_id" name="user_id" class="form-select">
                        <option value="">All users</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected((string) request('user_id') === (string) $user->id)>
                                {{ $user->name }} — {{ $user->email }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 col-xl-2">
                    <label for="event" class="form-label">Event</label>
                    <input id="event" name="event" type="text" class="form-control" value="{{ request('event') }}" placeholder="user_updated">
                </div>

                <div class="col-md-6 col-xl-3">
                    <label for="subject_type" class="form-label">Model class</label>
                    <input id="subject_type" name="subject_type" type="text" class="form-control" value="{{ request('subject_type') }}" placeholder="App\Models\User">
                </div>

                <div class="col-md-6 col-xl-2">
                    <label for="ip" class="form-label">IP address</label>
                    <input id="ip" name="ip" type="text" class="form-control" value="{{ request('ip') }}" placeholder="192.0.2.10">
                </div>

                <div class="col-md-6 col-xl-2">
                    <label for="date_from" class="form-label">From</label>
                    <input id="date_from" name="date_from" type="date" class="form-control" value="{{ request('date_from') }}">
                </div>

                <div class="col-md-6 col-xl-2">
                    <label for="date_to" class="form-label">To</label>
                    <input id="date_to" name="date_to" type="date" class="form-control" value="{{ request('date_to') }}">
                </div>

                <div class="col-12 col-xl-4 ms-xl-auto d-flex flex-wrap justify-content-xl-end gap-2 filter-actions">
                    <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-outline-secondary">Clear Filters</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-filter me-2" aria-hidden="true"></i>Apply Filters
                    </button>
                </div>
            </form>
        </div>
    </div>

    <x-directory-table title="Audit Trail" description="Newest activities are shown first." :records="$logs" record-label="activity">
        <thead>
                    <tr>
                        <th scope="col">Date / Time</th>
                        <th scope="col">Activity</th>
                        <th scope="col">Subject</th>
                        <th scope="col">Action By</th>
                        <th scope="col">IP Address</th>
                        <th scope="col" class="text-end">Properties</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($logs as $log)
                        @php
                            $subjectName = $log->subject_type ? class_basename($log->subject_type) : 'System';
                            $properties = json_encode(
                                $log->properties ?? (object) [],
                                JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
                            );
                        @endphp
                        <tr>
                            <td class="text-nowrap">
                                <span class="d-block">{{ $log->created_at?->format(setting('date_format', 'd-m-Y')) ?? '—' }}</span>
                                <span class="text-secondary small">{{ $log->created_at?->format(setting('time_format', 'H:i')) }} · {{ $log->created_at?->diffForHumans() }}</span>
                            </td>
                            <td style="min-width: 260px;">
                                <span class="d-block text-gray-9">{{ $log->description }}</span>
                                <div class="d-flex flex-wrap gap-1 mt-2">
                                    <span class="role-chip">{{ $log->event ?: 'event' }}</span>
                                    @if ($log->log_name)
                                        <span class="meta-chip">{{ $log->log_name }}</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <strong class="d-block">{{ $subjectName }}</strong>
                                @if ($log->subject_id)
                                    <code>#{{ $log->subject_id }}</code>
                                @else
                                    <span class="text-secondary small">No model</span>
                                @endif
                            </td>
                            <td>
                                @if ($log->causer instanceof \App\Models\User)
                                    <a href="{{ route('admin.users.show', $log->causer) }}" class="fw-semibold d-block">{{ $log->causer->name }}</a>
                                    <span class="text-secondary small">{{ $log->causer->email }}</span>
                                @elseif ($log->causer)
                                    <span class="fw-semibold d-block">{{ class_basename($log->causer_type) }}</span>
                                    <code>#{{ $log->causer_id }}</code>
                                @else
                                    <span class="status-badge status-inactive"><i class="ti ti-settings" aria-hidden="true"></i>System</span>
                                @endif
                            </td>
                            <td><code>{{ data_get($log->properties, 'request.ip') ?: '—' }}</code></td>
                            <td>
                                <div class="action-group">
                                    <button type="button"
                                            class="action-btn js-activity-properties"
                                            View Properties"
                                            View Properties for activity {{ $log->id }}"
                                            data-description="{{ $log->description }}"
                                            data-properties="{{ $properties }}">
                                        <i class="ti ti-code-dots" aria-hidden="true"></i>
                                    </button>
                                    <a href="{{ route('admin.activity-logs.show', $log) }}" class="action-btn" title="Open Activity" aria-label="Open Activity {{ $log->id }}">
                                        <i class="ti ti-eye" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
            <x-directory-empty columns="6" title="No Matching Activity" icon="ti-activity-heartbeat">Adjust the filters to broaden the audit trail.</x-directory-empty>
        @endforelse
                    </tbody>
    </x-directory-table>

</div>

<div class="modal fade" id="activity-properties-modal" tabindex="-1" aria-labelledby="activity-properties-title" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-18" id="activity-properties-title">Activity Properties</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <pre class="json-viewer" id="activity-properties-content">{}</pre>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalElement = document.getElementById('activity-properties-modal');
        const titleElement = document.getElementById('activity-properties-title');
        const contentElement = document.getElementById('activity-properties-content');

        if (!modalElement || !titleElement || !contentElement) {
            return;
        }

        const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

        document.querySelectorAll('.js-activity-properties').forEach(function (button) {
            button.addEventListener('click', function () {
                titleElement.textContent = this.dataset.description || 'Activity properties';

                try {
                    contentElement.textContent = JSON.stringify(JSON.parse(this.dataset.properties || '{}'), null, 2);
                } catch (error) {
                    contentElement.textContent = this.dataset.properties || '{}';
                }

                modal.show();
            });
        });
    });
</script>
@endpush
