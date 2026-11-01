@extends('layouts.app')
@section('title','Dashboard') @section('page-title','Administration Dashboard')
@section('content')
<div class="row g-3 mb-4">
 @foreach([['Users',$stats['users'],'bi-people'],['Active Users',$stats['active_users'],'bi-person-check'],['Roles',$stats['roles'],'bi-person-badge'],['Menus',$stats['menus'],'bi-list-nested'],['Unauthorized / 24h',$stats['unauthorized'],'bi-shield-exclamation']] as [$label,$value,$icon])
 <div class="col-md-6 col-xl"><div class="card p-3 h-100"><div class="d-flex align-items-center gap-3"><div class="stat-icon"><i class="bi {{ $icon }}"></i></div><div><div class="text-secondary small">{{ $label }}</div><div class="fs-4 fw-bold">{{ $value }}</div></div></div></div></div>
 @endforeach
</div>
<div class="card"><div class="card-header bg-white py-3"><strong>Recent Activity</strong></div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>When</th><th>Event</th><th>Description</th><th>User</th></tr></thead><tbody>
@forelse($activities as $a)<tr><td>{{ $a->created_at?->diffForHumans() }}</td><td><code>{{ $a->event }}</code></td><td>{{ $a->description }}</td><td>{{ $a->causer?->name ?? 'System' }}</td></tr>@empty<tr><td colspan="4" class="text-center text-secondary py-4">No activity yet.</td></tr>@endforelse
</tbody></table></div></div>
@endsection
