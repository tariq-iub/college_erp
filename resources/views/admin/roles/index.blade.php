@extends('layouts.app') @section('title','Roles') @section('page-title','Roles')
@section('content')
<div class="text-end mb-3"><a href="{{ route('admin.roles.create') }}" class="btn btn-primary">New Role</a></div>
<div class="card"><div class="table-responsive"><table class="table mb-0 align-middle"><thead><tr><th>Role</th><th>Status</th><th>Users</th><th>Menus</th><th></th></tr></thead><tbody>
@foreach($roles as $role)<tr><td><strong>{{ $role->name }}</strong><div><code>{{ $role->slug }}</code></div></td><td>{{ $role->is_active?'Active':'Inactive' }}</td><td>{{ $role->users_count }}</td><td>{{ $role->menus_count }}</td><td class="text-end"><a href="{{ route('admin.roles.show',$role) }}" class="btn btn-sm btn-outline-primary">Open</a></td></tr>@endforeach
</tbody></table></div><div class="card-footer bg-white">{{ $roles->links() }}</div></div>
@endsection
