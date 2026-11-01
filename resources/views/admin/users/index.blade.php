@extends('layouts.app') @section('title','Users') @section('page-title','Users')
@section('content')
<div class="d-flex justify-content-between mb-3"><form class="d-flex gap-2"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search users"><button class="btn btn-outline-secondary">Search</button></form><a href="{{ route('admin.users.create') }}" class="btn btn-primary">New User</a></div>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>User</th><th>Status</th><th>Roles</th><th></th></tr></thead><tbody>
@forelse($users as $user)<tr><td><strong>{{ $user->name }}</strong><div class="text-secondary small">{{ $user->email }}</div></td><td><span class="badge {{ $user->is_active?'badge-soft-success':'badge-soft-danger' }}">{{ $user->is_active?'Active':'Inactive' }}</span></td><td>@foreach($user->roles as $role)<span class="badge text-bg-light me-1">{{ $role->name }}</span>@endforeach</td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.users.show',$user) }}">Open</a></td></tr>
@empty<tr><td colspan="4" class="text-center py-5 text-secondary">No users found.</td></tr>@endforelse
</tbody></table></div><div class="card-footer bg-white">{{ $users->links() }}</div></div>
@endsection
