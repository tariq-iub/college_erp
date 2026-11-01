@extends('layouts.app') @section('title',$role->exists?'Edit Role':'New Role') @section('page-title',$role->exists?'Edit Role':'New Role')
@section('content')
<form method="POST" action="{{ $role->exists?route('admin.roles.update',$role):route('admin.roles.store') }}" class="card p-4" style="max-width:800px">@csrf @if($role->exists)@method('PUT')@endif
<div class="mb-3"><label class="form-label">Name</label><input name="name" class="form-control" value="{{ old('name',$role->name) }}" required></div>
<div class="mb-3"><label class="form-label">Slug</label><input name="slug" class="form-control" value="{{ old('slug',$role->slug) }}" required></div>
<div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control">{{ old('description',$role->description) }}</textarea></div>
<div class="mb-3"><label class="form-label">Status</label><select name="is_active" class="form-select"><option value="1" @selected(old('is_active',$role->is_active??1)==1)>Active</option><option value="0" @selected(old('is_active',$role->is_active??1)==0)>Inactive</option></select></div>
<button class="btn btn-primary">Save</button></form>
@endsection
